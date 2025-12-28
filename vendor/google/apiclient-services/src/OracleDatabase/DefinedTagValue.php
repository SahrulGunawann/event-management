<?php


namespace Google\Service\OracleDatabase;

class DefinedTagValue extends \Google\Model
{
  
  public $tags;

  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
}


class_alias(DefinedTagValue::class, 'Google_Service_OracleDatabase_DefinedTagValue');
