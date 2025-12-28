<?php


namespace Google\Service\ArtifactRegistry;

class Hash extends \Google\Model
{
  
  public const TYPE_HASH_TYPE_UNSPECIFIED = 'HASH_TYPE_UNSPECIFIED';
  
  public const TYPE_SHA256 = 'SHA256';
  
  public const TYPE_MD5 = 'MD5';
  
  public $type;
  
  public $value;

  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(Hash::class, 'Google_Service_ArtifactRegistry_Hash');
