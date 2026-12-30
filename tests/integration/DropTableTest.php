<?php

namespace Tests;

class DropTableTest extends TestCase
{
    public function set_up()
    {
        parent::set_up();
        // Exercise real DDL instead of WP PHPUnit's TEMPORARY table substitutions.
        remove_filter('query', array($this, '_create_temporary_tables'));
        remove_filter('query', array($this, '_drop_temporary_tables'));
    }

    private function tableExists($table)
    {
        global $wpdb;
        $found = $wpdb->get_var(
            $wpdb->prepare("SELECT name FROM sqlite_master WHERE type = 'table' AND name = %s", $table)
        );
        return $found === $table;
    }

    /** @test */
    function drop_table_if_exists_actually_drops_the_table()
    {
        global $wpdb;

        $table = $wpdb->prefix . 'drop_test';
        $wpdb->query("DROP TABLE IF EXISTS `$table`");
        $this->assertFalse($this->tableExists($table));

        $wpdb->query("CREATE TABLE `$table` (`id` bigint(20) NOT NULL)");
        $wpdb->query("INSERT INTO `$table` (`id`) VALUES (1)");
        $this->assertTrue($this->tableExists($table));

        $result = $wpdb->query("DROP TABLE IF EXISTS `$table`");

        $this->assertNotFalse($result);
        $this->assertSame('', $wpdb->last_error);
        $this->assertFalse($this->tableExists($table));
    }

    /** @test */
    function drop_table_if_exists_on_missing_table_succeeds()
    {
        global $wpdb;

        $table = $wpdb->prefix . 'nonexistent_drop_test';
        $wpdb->query("DROP TABLE IF EXISTS `$table`");

        $result = $wpdb->query("DROP TABLE IF EXISTS `$table`");

        $this->assertNotFalse($result);
        $this->assertSame('', $wpdb->last_error);
    }
}
