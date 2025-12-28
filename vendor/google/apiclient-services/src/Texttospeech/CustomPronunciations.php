<?php


namespace Google\Service\Texttospeech;

class CustomPronunciations extends \Google\Collection
{
  protected $collection_key = 'pronunciations';
  protected $pronunciationsType = CustomPronunciationParams::class;
  protected $pronunciationsDataType = 'array';

  
  public function setPronunciations($pronunciations)
  {
    $this->pronunciations = $pronunciations;
  }
  
  public function getPronunciations()
  {
    return $this->pronunciations;
  }
}


class_alias(CustomPronunciations::class, 'Google_Service_Texttospeech_CustomPronunciations');
