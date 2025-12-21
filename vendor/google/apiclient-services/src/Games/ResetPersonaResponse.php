<?php


namespace Google\Service\Games;

class ResetPersonaResponse extends \Google\Model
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


class_alias(ResetPersonaResponse::class, 'Google_Service_Games_ResetPersonaResponse');
