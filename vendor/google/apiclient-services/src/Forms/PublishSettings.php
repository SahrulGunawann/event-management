<?php


namespace Google\Service\Forms;

class PublishSettings extends \Google\Model
{
  protected $publishStateType = PublishState::class;
  protected $publishStateDataType = '';

  
  public function setPublishState(PublishState $publishState)
  {
    $this->publishState = $publishState;
  }
  
  public function getPublishState()
  {
    return $this->publishState;
  }
}


class_alias(PublishSettings::class, 'Google_Service_Forms_PublishSettings');
