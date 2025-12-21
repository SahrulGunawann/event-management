<?php


namespace Google\Service\Games;

class UnlinkPersonaResponse extends \Google\Model
{
  
  public $unlinked;

  
  public function setUnlinked($unlinked)
  {
    $this->unlinked = $unlinked;
  }
  
  public function getUnlinked()
  {
    return $this->unlinked;
  }
}


class_alias(UnlinkPersonaResponse::class, 'Google_Service_Games_UnlinkPersonaResponse');
