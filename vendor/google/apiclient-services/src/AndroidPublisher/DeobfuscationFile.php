<?php


namespace Google\Service\AndroidPublisher;

class DeobfuscationFile extends \Google\Model
{
  
  public const SYMBOL_TYPE_deobfuscationFileTypeUnspecified = 'deobfuscationFileTypeUnspecified';
  
  public const SYMBOL_TYPE_proguard = 'proguard';
  
  public const SYMBOL_TYPE_nativeCode = 'nativeCode';
  
  public $symbolType;

  
  public function setSymbolType($symbolType)
  {
    $this->symbolType = $symbolType;
  }
  
  public function getSymbolType()
  {
    return $this->symbolType;
  }
}


class_alias(DeobfuscationFile::class, 'Google_Service_AndroidPublisher_DeobfuscationFile');
