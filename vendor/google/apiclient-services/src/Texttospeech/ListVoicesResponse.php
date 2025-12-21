<?php


namespace Google\Service\Texttospeech;

class ListVoicesResponse extends \Google\Collection
{
  protected $collection_key = 'voices';
  protected $voicesType = Voice::class;
  protected $voicesDataType = 'array';

  
  public function setVoices($voices)
  {
    $this->voices = $voices;
  }
  
  public function getVoices()
  {
    return $this->voices;
  }
}


class_alias(ListVoicesResponse::class, 'Google_Service_Texttospeech_ListVoicesResponse');
