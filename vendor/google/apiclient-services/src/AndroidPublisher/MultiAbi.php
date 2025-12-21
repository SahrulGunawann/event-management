<?php


namespace Google\Service\AndroidPublisher;

class MultiAbi extends \Google\Collection
{
  protected $collection_key = 'abi';
  protected $abiType = Abi::class;
  protected $abiDataType = 'array';

  
  public function setAbi($abi)
  {
    $this->abi = $abi;
  }
  
  public function getAbi()
  {
    return $this->abi;
  }
}


class_alias(MultiAbi::class, 'Google_Service_AndroidPublisher_MultiAbi');
