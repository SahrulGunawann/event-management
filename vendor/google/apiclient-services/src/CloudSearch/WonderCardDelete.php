<?php


namespace Google\Service\CloudSearch;

class WonderCardDelete extends \Google\Model
{
  protected $messageMappingsType = WonderMessageMapping::class;
  protected $messageMappingsDataType = 'map';
  
  public $msgId;

  
  public function setMessageMappings($messageMappings)
  {
    $this->messageMappings = $messageMappings;
  }
  
  public function getMessageMappings()
  {
    return $this->messageMappings;
  }
  
  public function setMsgId($msgId)
  {
    $this->msgId = $msgId;
  }
  
  public function getMsgId()
  {
    return $this->msgId;
  }
}


class_alias(WonderCardDelete::class, 'Google_Service_CloudSearch_WonderCardDelete');
