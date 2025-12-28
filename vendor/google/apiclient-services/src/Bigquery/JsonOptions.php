<?php


namespace Google\Service\Bigquery;

class JsonOptions extends \Google\Model
{
  
  public $encoding;

  
  public function setEncoding($encoding)
  {
    $this->encoding = $encoding;
  }
  
  public function getEncoding()
  {
    return $this->encoding;
  }
}


class_alias(JsonOptions::class, 'Google_Service_Bigquery_JsonOptions');
