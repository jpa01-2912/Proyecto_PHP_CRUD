<?php
	namespace models;

	use config\Database;

	class Customer extends Model {
		// Definir la taula associada a la classe
		protected static $table = 'customers';

		// Constructor (mateix ordre que les columnes de la taula)
		public function __construct(
			public ?int    $customer_id=null,
			public ?string $email_address=null,
			public ?string $first_name=null,
			public ?string $last_name=null,
			public ?string $phone_number=null,
			public ?string $address_line1=null,
			public ?string $city=null,
			public ?string $state_province=null,
			public ?string $postal_code=null,
			public ?string $country=null,
			public ?string $created_at=null
		) { }

		// Mètode per guardar el client a la base de dades
		public function save() {
			error_reporting(E_ALL);
			try {
				// Connectar a la base de dades
				$db = new Database();
				$db->connectDB('C:/temp/config.db');

				// Obtenir el nom de la taula de la classe filla
				$table = static::$table;

				if (isset($this->customer_id)) {
					// Preparar l'UPDATE (el registre ja existeix)
					$sql = "UPDATE $table
							SET
								email_address = ?,
								first_name = ?,
								last_name = ?,
								phone_number = ?,
								address_line1 = ?,
								city = ?,
								state_province = ?,
								postal_code = ?,
								country = ?
							WHERE customer_id = ?";
					$stmt = $db->conn->prepare($sql);
					// Vincular els valors
					$stmt->bind_param("sssssssssi",
										$this->email_address,
										$this->first_name,
										$this->last_name,
										$this->phone_number,
										$this->address_line1,
										$this->city,
										$this->state_province,
										$this->postal_code,
										$this->country,
										$this->customer_id
										);
				} else {
					// Registre nou: l'ID l'assigna AUTO_INCREMENT
					$sql = "INSERT INTO $table (email_address, first_name, last_name, phone_number, address_line1, city, state_province, postal_code, country)
							VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
					$stmt = $db->conn->prepare($sql);
					// Vincular els valors
					$stmt->bind_param("sssssssss",
										$this->email_address,
										$this->first_name,
										$this->last_name,
										$this->phone_number,
										$this->address_line1,
										$this->city,
										$this->state_province,
										$this->postal_code,
										$this->country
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

		// Mètode per eliminar el client de la base de dades
		public function destroy() {
			error_reporting(E_ALL);
			try {
				// Connectar a la base de dades
				$db = new Database();
				$db->connectDB('C:/temp/config.db');

				// Obtenir el nom de la taula de la classe filla
				$table = self::$table;

				if (isset($this->customer_id)) {
					// Comprovar que el registre existeix (consulta preparada)
					$stmt = $db->conn->prepare("SELECT customer_id FROM $table WHERE customer_id = ?");
					$stmt->bind_param("i", $this->customer_id);
					$stmt->execute();
					$result = $stmt->get_result();

					// Comprovar si hi ha resultats
					if ($result->num_rows == 1) {
						$sql = "DELETE FROM $table
								WHERE customer_id = ?";
						$stmt = $db->conn->prepare($sql);
						// Vincular els valors
						$stmt->bind_param("i", $this->customer_id);
						// Executar la consulta
						$stmt->execute();
					} else {
						throw new \Exception("El client no existeix.");
					}
				} else {
					throw new \Exception("ID client no informat.");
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
