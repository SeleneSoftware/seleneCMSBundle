# Registers the Selene CMS entities with Doctrine.
# The bundle ships no migrations: generate them in this application.
doctrine:
    orm:
        mappings:
            seleneCMSBundle:
                type: attribute
                is_bundle: false
                dir: '__ENTITY_DIR__'
                prefix: 'Selene\CMSBundle\Entity'
