<?php

namespace AnketaBundle\Tests\Entity;

use AnketaBundle\Entity\Subject;
use PHPUnit_Framework_TestCase;

class SubjectTest extends PHPUnit_Framework_TestCase
{
    /**
     * @dataProvider subjectCodes
     */
    public function testGetCategory($code, $expected)
    {
        $subject = new Subject('Test');
        $subject->setCode($code);
        $this->assertSame($expected, $subject->getCategory());
    }

    public static function subjectCodes()
    {
        return array(
            array('FiF.KE/boES-08/15', 'boES'),
            array('FiF.KFDF/A-AboFI901/15', 'AboFI'),
            array('1-INF-101/15', 'INF'),
            array('FMFI.KI/1-INF-101/15', 'INF'),
            array('FaF.KF/ABC-Mgr/15', 'Mgr'),
            array('FiF.KE/A-08/15', Subject::NO_CATEGORY),
            array('FMFI.KI/boES-08/15', Subject::NO_CATEGORY),
        );
    }
}
