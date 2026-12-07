security:
    password_hashers:
        Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface: 'auto'

    providers:
        selene_users:
            entity:
                class: Selene\CMSBundle\Entity\User
                property: email

    firewalls:
        dev:
            pattern: ^/(_(profiler|wdt)|css|images|js)/
            security: false
        main:
            lazy: true
            provider: selene_users
            custom_authenticators:
                - Selene\CMSBundle\Security\AppFormAuthenticator
            logout:
                path: selene_cms_logout

    access_control:
        - { path: ^/admin, roles: ROLE_ADMIN }
