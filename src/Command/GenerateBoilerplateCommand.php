<?php

namespace Selene\CMSBundle\Command;

use Selene\CMSBundle\Entity\User;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Filesystem\Path;

/**
 * Writes the controllers, templates and configuration a host application needs
 * to use the CMS. Existing files are never overwritten.
 */
#[AsCommand(
    name: 'selene:generate:boilerplate',
    description: 'Generate the controllers, templates and configuration for Selene CMS',
)]
class GenerateBoilerplateCommand extends Command
{
    private const SKELETON_DIR = __DIR__.'/../../skeleton';

    private const CONTROLLERS = [
        'BlogController',
        'SecurityController',
        'RegistrationController',
        'ProfileController',
        'Admin/DashboardController',
    ];

    private const TEMPLATES = [
        'base.html.twig',
        'blog/index.html.twig',
        'blog/post.html.twig',
        'security/login.html.twig',
        'registration/register.html.twig',
        'confirmation_email.html.twig',
        'profile/index.html.twig',
        'admin/dashboard.html.twig',
    ];

    public function __construct(
        #[Autowire('%kernel.project_dir%')]
        private string $projectDir,
        private Filesystem $filesystem = new Filesystem(),
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addOption('namespace', null, InputOption::VALUE_REQUIRED, 'Root namespace of the application, mapped to src/', 'App')
            ->addOption('dry-run', null, InputOption::VALUE_NONE, 'List what would be created without writing anything')
            ->setHelp(<<<'HELP'
                The <info>%command.name%</info> command adds the files Selene CMS needs to your application:

                  <info>php %command.full_name%</info>

                Files that already exist are left untouched, so it is safe to run again.
                If the application already has a security configuration, the command prints
                the settings to merge into it instead of changing it.
                HELP)
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $dryRun = $input->getOption('dry-run');
        $namespace = trim((string) $input->getOption('namespace'), '\\');

        if (!preg_match('/^[A-Za-z_]\w*(\\\\[A-Za-z_]\w*)*$/D', $namespace)) {
            $io->error(sprintf('"%s" is not a valid PHP namespace.', $namespace));

            return Command::INVALID;
        }

        $hasSecurityConfig = [] !== array_filter(
            ['yaml', 'yml', 'php', 'xml'],
            fn (string $extension): bool => $this->filesystem->exists($this->projectDir.'/config/packages/security.'.$extension)
        );

        $skipped = [];
        foreach ($this->getFiles($namespace, !$hasSecurityConfig) as $target => $contents) {
            $path = $this->projectDir.'/'.$target;

            if ($this->filesystem->exists($path)) {
                $skipped[] = $target;
                $io->writeln(sprintf(' <comment>exists</comment>  %s', $target));
                continue;
            }

            if (!$dryRun) {
                $this->filesystem->dumpFile($path, $contents);
            }
            $io->writeln(sprintf(' <info>%s</info>  %s', $dryRun ? 'would create' : 'created', $target));
        }

        if ([] !== $skipped) {
            $io->note('Existing files were not changed. An existing controller must extend the Selene controller for its routes to be available.');
        }

        if ($hasSecurityConfig) {
            $io->section('Merge these settings into your security configuration');
            $io->writeln($this->read('config/security.yaml.tpl'), OutputInterface::OUTPUT_RAW);
        }

        if ($dryRun) {
            $io->success('Dry run: nothing was written.');

            return Command::SUCCESS;
        }

        $io->success('Boilerplate generated.');
        $io->listing([
            'Generate, review and run a database migration (doctrine:migrations:diff, doctrine:migrations:migrate).',
            'Create an administrator: php bin/console user:new --admin',
        ]);

        return Command::SUCCESS;
    }

    /**
     * @return array<string, string> file contents, keyed by path relative to the project
     */
    private function getFiles(string $namespace, bool $withSecurityConfig): array
    {
        $files = [];

        foreach (self::CONTROLLERS as $controller) {
            $files['src/Controller/'.$controller.'.php'] = strtr(
                $this->read('controller/'.$controller.'.tpl'),
                ['__NAMESPACE__' => $namespace]
            );
        }

        foreach (self::TEMPLATES as $template) {
            $files['templates/'.$template] = $this->read('templates/'.$template);
        }

        $files['config/packages/selene_cms.yaml'] = strtr(
            $this->read('config/selene_cms.yaml.tpl'),
            ['__ENTITY_DIR__' => $this->getEntityDir()]
        );

        if ($withSecurityConfig) {
            $files['config/packages/security.yaml'] = $this->read('config/security.yaml.tpl');
        }

        return $files;
    }

    /**
     * The bundle's entity directory, written so the configuration stays valid
     * when the application is moved or deployed elsewhere.
     */
    private function getEntityDir(): string
    {
        $entityDir = Path::canonicalize(\dirname((new \ReflectionClass(User::class))->getFileName()));

        if (!Path::isBasePath($this->projectDir, $entityDir)) {
            // The package is symlinked in from outside the project (a Composer path repository).
            return '%kernel.project_dir%/vendor/selenesoftware/cms-bundle/src/Entity';
        }

        return '%kernel.project_dir%/'.Path::makeRelative($entityDir, $this->projectDir);
    }

    private function read(string $file): string
    {
        $contents = file_get_contents(self::SKELETON_DIR.'/'.$file);

        if (false === $contents) {
            throw new \RuntimeException(sprintf('Unable to read skeleton file "%s".', $file));
        }

        return $contents;
    }
}
