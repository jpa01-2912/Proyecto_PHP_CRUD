<?php
    namespace models;

    class Country extends Model {
        protected static $table = 'countries';

        public function __construct(
            public ?string $state_code = null,
            public ?string $state_name = null
        ) { }

        // Aquesta taula només es consulta (llista de valors)
        public function save() { }
        public function destroy() { }
    }
?>