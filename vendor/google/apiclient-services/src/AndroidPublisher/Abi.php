<?php


namespace Google\Service\AndroidPublisher;

class Abi extends \Google\Model
{
  
  public const ALIAS_UNSPECIFIED_CPU_ARCHITECTURE = 'UNSPECIFIED_CPU_ARCHITECTURE';
  
  public const ALIAS_ARMEABI = 'ARMEABI';
  
  public const ALIAS_ARMEABI_V7A = 'ARMEABI_V7A';
  
  public const ALIAS_ARM64_V8A = 'ARM64_V8A';
  
  public const ALIAS_X86 = 'X86';
  
  public const ALIAS_X86_64 = 'X86_64';
  
  public const ALIAS_RISCV64 = 'RISCV64';
  
  public $alias;

  
  public function setAlias($alias)
  {
    $this->alias = $alias;
  }
  
  public function getAlias()
  {
    return $this->alias;
  }
}


class_alias(Abi::class, 'Google_Service_AndroidPublisher_Abi');
