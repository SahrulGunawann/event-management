<?php


namespace Google\Service\YouTube;

class PlaylistContentDetails extends \Google\Model
{
  
  public $itemCount;

  
  public function setItemCount($itemCount)
  {
    $this->itemCount = $itemCount;
  }
  
  public function getItemCount()
  {
    return $this->itemCount;
  }
}


class_alias(PlaylistContentDetails::class, 'Google_Service_YouTube_PlaylistContentDetails');
