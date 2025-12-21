<?php


namespace Google\Service\ServiceConsumerManagement;

class BackendRule extends \Google\Model
{
  public const PATH_TRANSLATION_PATH_TRANSLATION_UNSPECIFIED = 'PATH_TRANSLATION_UNSPECIFIED';
  public const PATH_TRANSLATION_CONSTANT_ADDRESS = 'CONSTANT_ADDRESS';
  
  public const PATH_TRANSLATION_APPEND_PATH_TO_ADDRESS = 'APPEND_PATH_TO_ADDRESS';
  
  public $address;
  
  public $deadline;
  
  public $disableAuth;
  
  public $jwtAudience;
  
  public $loadBalancingPolicy;
  
  public $minDeadline;
  
  public $operationDeadline;
  protected $overridesByRequestProtocolType = BackendRule::class;
  protected $overridesByRequestProtocolDataType = 'map';
  
  public $pathTranslation;
  
  public $protocol;
  
  public $selector;

  
  public function setAddress($address)
  {
    $this->address = $address;
  }
  
  public function getAddress()
  {
    return $this->address;
  }
  public function setDeadline($deadline)
  {
    $this->deadline = $deadline;
  }
  public function getDeadline()
  {
    return $this->deadline;
  }
  
  public function setDisableAuth($disableAuth)
  {
    $this->disableAuth = $disableAuth;
  }
  
  public function getDisableAuth()
  {
    return $this->disableAuth;
  }
  
  public function setJwtAudience($jwtAudience)
  {
    $this->jwtAudience = $jwtAudience;
  }
  
  public function getJwtAudience()
  {
    return $this->jwtAudience;
  }
  
  public function setLoadBalancingPolicy($loadBalancingPolicy)
  {
    $this->loadBalancingPolicy = $loadBalancingPolicy;
  }
  
  public function getLoadBalancingPolicy()
  {
    return $this->loadBalancingPolicy;
  }
  public function setMinDeadline($minDeadline)
  {
    $this->minDeadline = $minDeadline;
  }
  public function getMinDeadline()
  {
    return $this->minDeadline;
  }
  public function setOperationDeadline($operationDeadline)
  {
    $this->operationDeadline = $operationDeadline;
  }
  public function getOperationDeadline()
  {
    return $this->operationDeadline;
  }
  
  public function setOverridesByRequestProtocol($overridesByRequestProtocol)
  {
    $this->overridesByRequestProtocol = $overridesByRequestProtocol;
  }
  
  public function getOverridesByRequestProtocol()
  {
    return $this->overridesByRequestProtocol;
  }
  
  public function setPathTranslation($pathTranslation)
  {
    $this->pathTranslation = $pathTranslation;
  }
  
  public function getPathTranslation()
  {
    return $this->pathTranslation;
  }
  
  public function setProtocol($protocol)
  {
    $this->protocol = $protocol;
  }
  
  public function getProtocol()
  {
    return $this->protocol;
  }
  
  public function setSelector($selector)
  {
    $this->selector = $selector;
  }
  
  public function getSelector()
  {
    return $this->selector;
  }
}


class_alias(BackendRule::class, 'Google_Service_ServiceConsumerManagement_BackendRule');
