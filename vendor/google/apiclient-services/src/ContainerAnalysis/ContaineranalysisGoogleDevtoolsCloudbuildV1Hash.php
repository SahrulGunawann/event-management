<?php


namespace Google\Service\ContainerAnalysis;

class ContaineranalysisGoogleDevtoolsCloudbuildV1Hash extends \Google\Model
{
  
  public const TYPE_NONE = 'NONE';
  
  public const TYPE_SHA256 = 'SHA256';
  
  public const TYPE_MD5 = 'MD5';
  
  public const TYPE_GO_MODULE_H1 = 'GO_MODULE_H1';
  
  public const TYPE_SHA512 = 'SHA512';
  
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


class_alias(ContaineranalysisGoogleDevtoolsCloudbuildV1Hash::class, 'Google_Service_ContainerAnalysis_ContaineranalysisGoogleDevtoolsCloudbuildV1Hash');
