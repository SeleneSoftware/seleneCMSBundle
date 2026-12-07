<?php

namespace Selene\CMSBundle\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Selene\CMSBundle\Command\GenerateBoilerplateCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Tester\CommandTester;
use Symfony\Component\Filesystem\Filesystem;

class GenerateBoilerplateCommandTest extends TestCase
{
    private string $projectDir;

    private Filesystem $filesystem;

    protected function setUp(): void
    {
        $this->filesystem = new Filesystem();
        $this->projectDir = sys_get_temp_dir().'/selene_boilerplate_'.bin2hex(random_bytes(6));
        $this->filesystem->mkdir($this->projectDir);
    }

    protected function tearDown(): void
    {
        $this->filesystem->remove($this->projectDir);
    }

    public function testGeneratesControllersTemplatesAndConfiguration(): void
    {
        $tester = $this->execute();

        $tester->assertCommandIsSuccessful();
        foreach ([
            'src/Controller/BlogController.php',
            'src/Controller/SecurityController.php',
            'src/Controller/RegistrationController.php',
            'src/Controller/ProfileController.php',
            'src/Controller/Admin/DashboardController.php',
            'templates/blog/index.html.twig',
            'templates/security/login.html.twig',
            'templates/registration/register.html.twig',
            'templates/confirmation_email.html.twig',
            'config/packages/selene_cms.yaml',
            'config/packages/security.yaml',
        ] as $file) {
            $this->assertFileExists($this->projectDir.'/'.$file);
        }
    }

    public function testUsesTheGivenNamespace(): void
    {
        $this->execute(['--namespace' => 'Acme\\Site\\']);

        $this->assertStringContainsString(
            'namespace Acme\\Site\\Controller\\Admin;',
            file_get_contents($this->projectDir.'/src/Controller/Admin/DashboardController.php')
        );
    }

    public function testRejectsAnInvalidNamespace(): void
    {
        $tester = $this->execute(['--namespace' => 'App; echo 1']);

        $this->assertSame(Command::INVALID, $tester->getStatusCode());
        $this->assertDirectoryDoesNotExist($this->projectDir.'/src');
    }

    public function testNeverOverwritesExistingFiles(): void
    {
        $this->filesystem->dumpFile($this->projectDir.'/templates/base.html.twig', 'mine');
        $this->filesystem->dumpFile($this->projectDir.'/config/packages/security.yaml', 'mine too');

        $tester = $this->execute();

        $this->assertStringEqualsFile($this->projectDir.'/templates/base.html.twig', 'mine');
        $this->assertStringEqualsFile($this->projectDir.'/config/packages/security.yaml', 'mine too');
        $this->assertStringContainsString('custom_authenticators', $tester->getDisplay());
    }

    public function testDryRunWritesNothing(): void
    {
        $tester = $this->execute(['--dry-run' => true]);

        $tester->assertCommandIsSuccessful();
        $this->assertSame(['.', '..'], scandir($this->projectDir));
    }

    private function execute(array $input = []): CommandTester
    {
        $tester = new CommandTester(new GenerateBoilerplateCommand($this->projectDir));
        $tester->execute($input);

        return $tester;
    }
}
