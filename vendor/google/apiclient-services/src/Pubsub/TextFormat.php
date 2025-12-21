<?php


namespace Google\Service\Pubsub;

class TextFormat extends \Google\Model
{
  
  public $delimiter;

  
  public function setDelimiter($delimiter)
  {
    $this->delimiter = $delimiter;
  }
  
  public function getDelimiter()
  {
    return $this->delimiter;
  }
}


class_alias(TextFormat::class, 'Google_Service_Pubsub_TextFormat');
