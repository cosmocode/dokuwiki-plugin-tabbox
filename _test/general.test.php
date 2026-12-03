<?php
/**
 * General tests for the tabbox plugin
 *
 * @group plugin_tabbox
 * @group plugins
 */
class general_plugin_tabbox_test extends DokuWikiTest {

    protected $pluginsEnabled = array('tabbox');

    public function test_tabbox_tags_are_case_insensitive() {
        $text = "<Tabbox First>\nFirst content\n<TABBOX Second>\nSecond content\n</tAbBoX>\n\n"
              . "<tabbox Third>\nThird content\n</tabbox>";
        $tags = array();

        foreach (p_get_instructions($text) as $instruction) {
            if ($instruction[0] !== 'plugin' || $instruction[1][0] !== 'tabbox') continue;
            list($state, $match) = $instruction[1][1];
            if ($state === DOKU_LEXER_UNMATCHED) continue;
            $tags[] = array($state, $match);
        }

        $this->assertSame(array(
            array(DOKU_LEXER_ENTER, '<Tabbox First>'),
            array(DOKU_LEXER_ENTER, '<TABBOX Second>'),
            array(DOKU_LEXER_EXIT, '</tAbBoX>'),
            array(DOKU_LEXER_ENTER, '<tabbox Third>'),
            array(DOKU_LEXER_EXIT, '</tabbox>'),
        ), $tags);
    }

    /**
     * Simple test to make sure the plugin.info.txt is in correct format
     */
    public function test_plugininfo() {
        $file = __DIR__.'/../plugin.info.txt';
        $this->assertFileExists($file);

        $info = confToHash($file);

        $this->assertArrayHasKey('base', $info);
        $this->assertArrayHasKey('author', $info);
        $this->assertArrayHasKey('email', $info);
        $this->assertArrayHasKey('date', $info);
        $this->assertArrayHasKey('name', $info);
        $this->assertArrayHasKey('desc', $info);
        $this->assertArrayHasKey('url', $info);

        $this->assertEquals('tabbox', $info['base']);
        $this->assertRegExp('/^https?:\/\//', $info['url']);
        $this->assertTrue(mail_isvalid($info['email']));
        $this->assertRegExp('/^\d\d\d\d-\d\d-\d\d$/', $info['date']);
        $this->assertTrue(false !== strtotime($info['date']));
    }
}
