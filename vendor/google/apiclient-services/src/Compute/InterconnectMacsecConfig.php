<?php


namespace Google\Service\Compute;

class InterconnectMacsecConfig extends \Google\Collection
{
  protected $collection_key = 'preSharedKeys';
  protected $preSharedKeysType = InterconnectMacsecConfigPreSharedKey::class;
  protected $preSharedKeysDataType = 'array';

  
  public function setPreSharedKeys($preSharedKeys)
  {
    $this->preSharedKeys = $preSharedKeys;
  }
  
  public function getPreSharedKeys()
  {
    return $this->preSharedKeys;
  }
}


class_alias(InterconnectMacsecConfig::class, 'Google_Service_Compute_InterconnectMacsecConfig');
