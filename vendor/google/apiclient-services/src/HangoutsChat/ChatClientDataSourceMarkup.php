<?php


namespace Google\Service\HangoutsChat;

class ChatClientDataSourceMarkup extends \Google\Model
{
  protected $spaceDataSourceType = SpaceDataSource::class;
  protected $spaceDataSourceDataType = '';

  
  public function setSpaceDataSource(SpaceDataSource $spaceDataSource)
  {
    $this->spaceDataSource = $spaceDataSource;
  }
  
  public function getSpaceDataSource()
  {
    return $this->spaceDataSource;
  }
}


class_alias(ChatClientDataSourceMarkup::class, 'Google_Service_HangoutsChat_ChatClientDataSourceMarkup');
