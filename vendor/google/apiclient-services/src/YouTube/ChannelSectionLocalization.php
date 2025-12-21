<?php


namespace Google\Service\YouTube;

class ChannelSectionLocalization extends \Google\Model
{
  
  public $title;

  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(ChannelSectionLocalization::class, 'Google_Service_YouTube_ChannelSectionLocalization');
