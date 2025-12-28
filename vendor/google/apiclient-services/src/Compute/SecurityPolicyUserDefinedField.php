<?php


namespace Google\Service\Compute;

class SecurityPolicyUserDefinedField extends \Google\Model
{
  public const BASE_IPV4 = 'IPV4';
  public const BASE_IPV6 = 'IPV6';
  public const BASE_TCP = 'TCP';
  public const BASE_UDP = 'UDP';
  
  public $base;
  
  public $mask;
  
  public $name;
  
  public $offset;
  
  public $size;

  
  public function setBase($base)
  {
    $this->base = $base;
  }
  
  public function getBase()
  {
    return $this->base;
  }
  
  public function setMask($mask)
  {
    $this->mask = $mask;
  }
  
  public function getMask()
  {
    return $this->mask;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOffset($offset)
  {
    $this->offset = $offset;
  }
  
  public function getOffset()
  {
    return $this->offset;
  }
  
  public function setSize($size)
  {
    $this->size = $size;
  }
  
  public function getSize()
  {
    return $this->size;
  }
}


class_alias(SecurityPolicyUserDefinedField::class, 'Google_Service_Compute_SecurityPolicyUserDefinedField');
