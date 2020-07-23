<?php
/**
 * Created by PhpStorm.
 * User: Freelance
 * Date: 9/03/2019
 * Time: 11:40 PM
 */

namespace MatutinoFilms\SystemBundle\MetaData;

/**
 * Class LookupCategory
 * @package MatutinoFilms\SystemBundle\MetaData
 */
class LookupCategory
{
    const SOUND_MIX = 'sound-mix';
    const SOUND_MIX_LABEL = 'Sound Mix';
    const COLOR = 'color';
    const COLOR_LABEL = 'Color';
    const ASPECT_RATIO = 'aspect-ratio';
    const ASPECT_RATIO_LABEL = 'Aspect Ratio';
    const CAMERA = 'camera';
    const CAMERA_LABEL = 'Camera';
    const PRINTED_FILM_FORMAT = 'printed-film-format';
    const PRINTED_FILM_FORMAT_LABEL = 'Printed Film Format';

    public static function getChoices()
    {
        return [
            self::SOUND_MIX_LABEL => self::SOUND_MIX,
            self::COLOR_LABEL => self::COLOR,
            self::ASPECT_RATIO_LABEL => self::ASPECT_RATIO,
            self::CAMERA_LABEL => self::CAMERA,
            self::PRINTED_FILM_FORMAT_LABEL => self::PRINTED_FILM_FORMAT,
        ];
    }

    public static function getOptions()
    {
        return [
            self::SOUND_MIX => self::SOUND_MIX_LABEL,
            self::COLOR => self::COLOR_LABEL,
            self::ASPECT_RATIO => self::ASPECT_RATIO_LABEL,
            self::CAMERA => self::CAMERA_LABEL,
            self::PRINTED_FILM_FORMAT => self::PRINTED_FILM_FORMAT_LABEL,
        ];
    }
}