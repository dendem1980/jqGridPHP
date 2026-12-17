<?php

class test_data_generator
{
    protected $DB;

    public function __construct(jqGridLoader $loader)
    {
        $this->DB = $loader->loadDB();
    }

    public function run()
    {
        echo 'generating test data<br>';

        //-----------
        // Get essential data
        //-----------

        $first_names = array_map('trim', array_map('ucfirst', array_map('strtolower', file('misc/first_names.txt'))));
        $last_names = array_map('trim', array_map('ucfirst', array_map('strtolower', file('misc/last_names.txt'))));
        $country_list = array_map('trim', file('misc/countries.txt'));

        $mail_suffix = array('@mail.ru', '@list.ru', '@gmail.com', '@yahoo.com', '@yandex.ru', '@inbox.ru');

        $book_prefix = array('Life of', 'Death of', 'Boots of', 'Smile at', 'Laugh at', 'Lurk behind', 'Attack of', 'Toy for', 'Database on', 'Postgresql for', 'Mysql on', 'PC under', 'Macs for', 'Unlimited', 'Pirates kills', 'Parrot behind', 'Virtual', 'Default', 'Rendering of', 'Cartoons about', 'PHP for', 'jQuery rulez on', 'Mail for', 'Dinosaur bites', 'Random name for', 'Scary spider', 'Blue dragon', 'Final fantasy of', 'Black magic for', 'Frogs dream about');

        //-----------
        // Create tables
        //-----------

        set_time_limit(60 * 10);

        $this->DB->query("
			CREATE TABLE IF NOT EXISTS lst_delivery_types (
			  id serial PRIMARY KEY,
			  name text NOT NULL
			);
		");

        $this->DB->query("
			CREATE TABLE IF NOT EXISTS tbl_books (
			  id serial PRIMARY KEY,
			  name varchar(100) NOT NULL,
			  price integer NOT NULL CHECK (price >= 0)
			);
		");

        $this->DB->query("
			CREATE TABLE IF NOT EXISTS tbl_customer (
			  id serial PRIMARY KEY,
			  first_name text NOT NULL,
			  last_name text,
			  email text NOT NULL,
			  phone text,
			  discount numeric(4,2) NOT NULL DEFAULT 0.00,
			  date_register timestamp NULL DEFAULT CURRENT_TIMESTAMP,
			  date_birth date DEFAULT NULL,
			  contract_type smallint NOT NULL DEFAULT 0
			);
		");

        $this->DB->query("
			CREATE TABLE IF NOT EXISTS tbl_order (
			  id serial PRIMARY KEY,
			  customer_id integer NOT NULL REFERENCES tbl_customer(id),
			  date_create timestamp NULL DEFAULT CURRENT_TIMESTAMP,
			  delivery_type smallint NOT NULL DEFAULT 0,
			  delivery_cost integer NOT NULL DEFAULT 0,
			  comment text
			);
		");
        $this->DB->query("CREATE INDEX IF NOT EXISTS tbl_order_customer_id_idx ON tbl_order (customer_id)");

        $this->DB->query("
			CREATE TABLE IF NOT EXISTS tbl_order_item (
			  id serial PRIMARY KEY,
			  order_id integer NOT NULL REFERENCES tbl_order(id),
			  book_id integer NOT NULL REFERENCES tbl_books(id),
			  price integer NOT NULL,
			  quantity smallint NOT NULL
			);
		");
        $this->DB->query("CREATE INDEX IF NOT EXISTS tbl_order_item_order_id_idx ON tbl_order_item (order_id)");
        $this->DB->query("CREATE INDEX IF NOT EXISTS tbl_order_item_book_id_idx ON tbl_order_item (book_id)");

        $this->DB->query("
			CREATE TABLE IF NOT EXISTS tbl_files (
			  id serial PRIMARY KEY,
			  filename text NOT NULL,
			  size integer NOT NULL,
			  comment text,
			  version integer NOT NULL DEFAULT 0
			);
		");

        $this->DB->query("
			CREATE TABLE IF NOT EXISTS tbl_tree (
			  id serial PRIMARY KEY,
			  parent_id integer NOT NULL,
			  node_name text NOT NULL,
			  price integer NOT NULL
			);
		");

        $this->DB->query("
			CREATE TABLE IF NOT EXISTS bnd_customer_country (
			  customer_id integer NOT NULL,
			  country_name varchar(255) NOT NULL,
			  value integer NOT NULL,
			  PRIMARY KEY (customer_id, country_name)
			);
		");

        //-----------
        // Truncate (child tables first - PostgreSQL FK constraints)
        //-----------

        $this->DB->query('TRUNCATE TABLE tbl_order_item CASCADE');
        $this->DB->query('TRUNCATE TABLE tbl_order CASCADE');
        $this->DB->query('TRUNCATE TABLE bnd_customer_country CASCADE');
        $this->DB->query('TRUNCATE TABLE tbl_customer CASCADE');
        $this->DB->query('TRUNCATE TABLE tbl_books CASCADE');
        $this->DB->query('TRUNCATE TABLE tbl_tree CASCADE');
        $this->DB->query('TRUNCATE TABLE lst_delivery_types CASCADE');
        //$this->DB->query('TRUNCATE TABLE tbl_files');


        //-----------
        // Generate data
        //-----------

        $this->DB->insert('lst_delivery_types', array('name' => 'Courier'));
        $this->DB->insert('lst_delivery_types', array('name' => 'Cash and carry'));
        $this->DB->insert('lst_delivery_types', array('name' => 'DHL'));

        #Generate books
        for($i = 0; $i <= 10000; $i++)
        {
            $book = array(
                'name' => $book_prefix[array_rand($book_prefix)] . ' ' . $first_names[array_rand($first_names)] . ' ' . $last_names[array_rand($last_names)],
                'price' => mt_rand(10, 3000),
            );

            $this->DB->insert('tbl_books', $book);
        }

        #Customers and order
        for($i = 0; $i < 1500; $i++)
        {
            #1. Generate customer
            $customer = array(
                'first_name' => $first_names[array_rand($first_names)],
                'last_name' => $last_names[array_rand($last_names)],
                'phone' => mt_rand(1, 7) . mt_rand(900, 925) . mt_rand(1000000, 9999999),
                'discount' => mt_rand(0, 30) / 100,
                'date_register' => date('Y-m-d H:i:s', mt_rand(strtotime('01.01.2011'), strtotime('10.06.2011'))),
                'date_birth' => date('Y-m-d', mt_rand(strtotime('01.01.1950'), strtotime('01.01.2000'))),
                'contract_type' => mt_rand(1, 3),
            );

            $customer['email'] = strtolower($customer['first_name']) . mt_rand(10, 99) . $mail_suffix[array_rand($mail_suffix)];

            $customer_id = $this->DB->insert('tbl_customer', $customer, true);

            #2. Generate orders
            $order_cnt = mt_rand(2, 5);

            for($j = 0; $j < $order_cnt; $j++)
            {
                $order = array(
                    'customer_id' => $customer_id,
                    'date_create' => date('Y-m-d H:i:s', mt_rand(strtotime('01.01.2011'), strtotime('10.06.2011'))),
                    'delivery_type' => mt_rand(1, 3),
                    'delivery_cost' => mt_rand(0, 50),
                );

                $order_id = $this->DB->insert('tbl_order', $order, true);

                $item_cnt = mt_rand(1, 5);

                for($u = 0; $u < $item_cnt; $u++)
                {
                    $item = array(
                        'order_id' => $order_id,
                        'book_id' => mt_rand(1, 10000),
                        'price' => mt_rand(10, 3000),
                        'quantity' => mt_rand(1, 10),
                    );

                    $this->DB->insert('tbl_order_item', $item);
                }
            }

            #3. Generate multi-col primary key
            $country_cnt = mt_rand(2, 5);

            foreach(array_rand($country_list, $country_cnt) as $k)
            {
                $ins = array(
                    'customer_id' => $customer_id,
                    'country_name' => $country_list[$k],
                    'value' => mt_rand(1, 100),
                );

                $this->DB->insert('bnd_customer_country', $ins);
            }
        }

        #tree
        $main_nodes = array(
            1 => 'Books',
            2 => 'Games',
            3 => 'Toys',
            4 => 'Cards',
            5 => 'Animals',
        );

        foreach($main_nodes as $k => $v)
        {
            $this->DB->insert('tbl_tree', array('node_name' => $v, 'parent_id' => 0, 'price' => mt_rand(30, 1000)));
        }

        for($i = 6; $i <= 500; $i++)
        {
            $ins = array(
                'parent_id' => mt_rand(1, $i),
                'node_name' => $book_prefix[array_rand($book_prefix)] . ' ' . $first_names[array_rand($first_names)],
                'price' => mt_rand(30, 1000),
            );

            $this->DB->insert('tbl_tree', $ins);
        }

        echo 'process complete!';
    }
}