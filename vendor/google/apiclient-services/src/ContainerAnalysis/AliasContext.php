<?php


namespace Google\Service\ContainerAnalysis;

class AliasContext extends \Google\Model
{
  
  public const KIND_KIND_UNSPECIFIED = 'KIND_UNSPECIFIED';
  
  public const KIND_FIXED = 'FIXED';
  
  public const KIND_MOVABLE = 'MOVABLE';
  
  public const KIND_OTHER = 'OTHER';
  
  public $kind;
  
  public $name;

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(AliasContext::class, 'Google_Service_ContainerAnalysis_AliasContext');
