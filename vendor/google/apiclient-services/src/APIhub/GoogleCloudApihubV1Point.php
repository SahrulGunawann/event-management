<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1Point extends \Google\Model
{
  
  public $character;
  
  public $line;

  
  public function setCharacter($character)
  {
    $this->character = $character;
  }
  
  public function getCharacter()
  {
    return $this->character;
  }
  
  public function setLine($line)
  {
    $this->line = $line;
  }
  
  public function getLine()
  {
    return $this->line;
  }
}


class_alias(GoogleCloudApihubV1Point::class, 'Google_Service_APIhub_GoogleCloudApihubV1Point');
