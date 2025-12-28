<?php


namespace Google\Service\CloudSearch;

class OtrChatMessageEvent extends \Google\Model
{
  
  public $expirationTimestampUsec;
  
  public $kansasRowId;
  
  public $kansasVersionInfo;
  
  public $messageOtrStatus;

  
  public function setExpirationTimestampUsec($expirationTimestampUsec)
  {
    $this->expirationTimestampUsec = $expirationTimestampUsec;
  }
  
  public function getExpirationTimestampUsec()
  {
    return $this->expirationTimestampUsec;
  }
  
  public function setKansasRowId($kansasRowId)
  {
    $this->kansasRowId = $kansasRowId;
  }
  
  public function getKansasRowId()
  {
    return $this->kansasRowId;
  }
  
  public function setKansasVersionInfo($kansasVersionInfo)
  {
    $this->kansasVersionInfo = $kansasVersionInfo;
  }
  
  public function getKansasVersionInfo()
  {
    return $this->kansasVersionInfo;
  }
  
  public function setMessageOtrStatus($messageOtrStatus)
  {
    $this->messageOtrStatus = $messageOtrStatus;
  }
  
  public function getMessageOtrStatus()
  {
    return $this->messageOtrStatus;
  }
}


class_alias(OtrChatMessageEvent::class, 'Google_Service_CloudSearch_OtrChatMessageEvent');
