<?php


namespace Google\Service\CloudSearch;

class MessageDeleted extends \Google\Collection
{
  protected $collection_key = 'wonderCardMappings';
  protected $imapSyncMappingsType = ImapSyncDelete::class;
  protected $imapSyncMappingsDataType = 'array';
  protected $messageKeysType = MultiKey::class;
  protected $messageKeysDataType = 'array';
  protected $wonderCardMappingsType = WonderCardDelete::class;
  protected $wonderCardMappingsDataType = 'array';

  
  public function setImapSyncMappings($imapSyncMappings)
  {
    $this->imapSyncMappings = $imapSyncMappings;
  }
  
  public function getImapSyncMappings()
  {
    return $this->imapSyncMappings;
  }
  
  public function setMessageKeys($messageKeys)
  {
    $this->messageKeys = $messageKeys;
  }
  
  public function getMessageKeys()
  {
    return $this->messageKeys;
  }
  
  public function setWonderCardMappings($wonderCardMappings)
  {
    $this->wonderCardMappings = $wonderCardMappings;
  }
  
  public function getWonderCardMappings()
  {
    return $this->wonderCardMappings;
  }
}


class_alias(MessageDeleted::class, 'Google_Service_CloudSearch_MessageDeleted');
