<?php
	namespace models;

	use config\Database;

	class Store extends Model {
		// Definir la taula associada a la classe
		protected static $table = 'stores';

		// Constructor (mateix ordre que les columnes de la taula)
		public function __construct(
			public ?int    $store_id=null,
			public ?string $store_name=null,
			public ?string $web_address=null,
			public ?string $address_line1=null,
			public ?string $city=null,
			public ?string $state_province=null,
			public ?string $postal_code=null,
			public ?string $country=null,
			public ?float  $latitude=null,
			public ?float  $longitude=null,
			public ?string $logo=null,
			public ?string $logo_mime_type=null,
			public ?string $logo_filename=null,
			public ?string $logo_charset=null,
			public ?string $logo_last_updated=null
		) { }

		// Mètode per guardar la botiga a la base de dades
		public function save() {
			error_reporting(E_ALL);
			try {
				// Connectar a la base de dades
				$db = new Database();
				$db->connectDB('C:/temp/config.db');

				// Obtenir el nom de la taula de la classe filla
				$table = static::$table;

				if (isset($this->store_id)) {
					// Preparar l'UPDATE (el registre ja existeix)
					$sql = "UPDATE $table
							SET
								store_name = ?,
								web_address = ?,
								address_line1 = ?,
								city = ?,
								state_province = ?,
								postal_code = ?,
								country = ?,
								latitude = ?,
								longitude = ?
							WHERE store_id = ?";
					$stmt = $db->conn->prepare($sql);
					// Vincular els valors
					$stmt->bind_param("sssssssddi",
										$this->store_name,
										$this->web_address,
										$this->address_line1,
										$this->city,
										$this->state_province,
										$this->postal_code,
										$this->country,
										$this->latitude,
										$this->longitude,
										$this->store_id
										);
				} else {
					// Registre nou: l'ID l'assigna AUTO_INCREMENT
					$sql = "INSERT INTO $table (store_name, web_address, address_line1, city, state_province, postal_code, country, latitude, longitude)
							VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
					$stmt = $db->conn->prepare($sql);
					// Vincular els valors
					$stmt->bind_param("sssssssdd",
										$this->store_name,
										$this->web_address,
										$this->address_line1,
										$this->city,
										$this->state_province,
										$this->postal_code,
										$this->country,
										$this->latitude,
										$this->longitude
										);
				}

				// Executar la consulta
				$stmt->execute();

				$db->conn->commit();
			} catch (\mysqli_sql_exception $e) {
				if ($db->conn)
					$db->conn->rollback();
				throw new \mysqli_sql_exception($e->getMessage());
			} finally {
				if ($db->conn)
					// Tancar la connexió
					$db->closeDB();
			}
		}

		// Mètode per eliminar la botiga de la base de dades
		public function destroy() {
			error_reporting(E_ALL);
			try {
				// Connectar a la base de dades
				$db = new Database();
				$db->connectDB('C:/temp/config.db');

				// Obtenir el nom de la taula de la classe filla
				$table = self::$table;

				if (isset($this->store_id)) {
					// Comprovar que el registre existeix (consulta preparada)
					$stmt = $db->conn->prepare("SELECT store_id FROM $table WHERE store_id = ?");
					$stmt->bind_param("i", $this->store_id);
					$stmt->execute();
					$result = $stmt->get_result();

					// Comprovar si hi ha resultats
					if ($result->num_rows == 1) {
						$sql = "DELETE FROM $table
								WHERE store_id = ?";
						$stmt = $db->conn->prepare($sql);
						// Vincular els valors
						$stmt->bind_param("i", $this->store_id);
						// Executar la consulta
						$stmt->execute();
					} else {
						throw new \Exception("La botiga no existeix.");
					}
				} else {
					throw new \Exception("ID botiga no informat.");
				}
				$db->conn->commit();
			} catch (\mysqli_sql_exception $e) {
				if ($db->conn)
					$db->conn->rollback();
				throw new \mysqli_sql_exception($e->getMessage());
			} finally {
				if ($db->conn)
					// Tancar la connexió
					$db->closeDB();
			}
		}
	}
?>
