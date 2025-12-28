<?php


namespace Google\Service\Slides;

class LineConnection extends \Google\Model
{
  
  public $connectedObjectId;
  
  public $connectionSiteIndex;

  
  public function setConnectedObjectId($connectedObjectId)
  {
    $this->connectedObjectId = $connectedObjectId;
  }
  
  public function getConnectedObjectId()
  {
    return $this->connectedObjectId;
  }
  
  public function setConnectionSiteIndex($connectionSiteIndex)
  {
    $this->connectionSiteIndex = $connectionSiteIndex;
  }
  
  public function getConnectionSiteIndex()
  {
    return $this->connectionSiteIndex;
  }
}


class_alias(LineConnection::class, 'Google_Service_Slides_LineConnection');
