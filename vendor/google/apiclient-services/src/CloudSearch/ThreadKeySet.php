<?php


namespace Google\Service\CloudSearch;

class ThreadKeySet extends \Google\Collection
{
  protected $collection_key = 'messageKeys';
  protected $messageKeysType = MultiKey::class;
  protected $messageKeysDataType = 'array';
  protected $newThreadKeyType = MultiKey::class;
  protected $newThreadKeyDataType = '';

  
  public function setMessageKeys($messageKeys)
  {
    $this->messageKeys = $messageKeys;
  }
  
  public function getMessageKeys()
  {
    return $this->messageKeys;
  }
  
  public function setNewThreadKey(MultiKey $newThreadKey)
  {
    $this->newThreadKey = $newThreadKey;
  }
  
  public function getNewThreadKey()
  {
    return $this->newThreadKey;
  }
}


class_alias(ThreadKeySet::class, 'Google_Service_CloudSearch_ThreadKeySet');
