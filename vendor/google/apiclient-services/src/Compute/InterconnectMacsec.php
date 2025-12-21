<?php


namespace Google\Service\Compute;

class InterconnectMacsec extends \Google\Collection
{
  protected $collection_key = 'preSharedKeys';
  
  public $failOpen;
  protected $preSharedKeysType = InterconnectMacsecPreSharedKey::class;
  protected $preSharedKeysDataType = 'array';

  
  public function setFailOpen($failOpen)
  {
    $this->failOpen = $failOpen;
  }
  
  public function getFailOpen()
  {
    return $this->failOpen;
  }
  
  public function setPreSharedKeys($preSharedKeys)
  {
    $this->preSharedKeys = $preSharedKeys;
  }
  
  public function getPreSharedKeys()
  {
    return $this->preSharedKeys;
  }
}


class_alias(InterconnectMacsec::class, 'Google_Service_Compute_InterconnectMacsec');
