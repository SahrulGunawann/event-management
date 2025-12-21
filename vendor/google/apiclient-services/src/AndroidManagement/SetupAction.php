<?php


namespace Google\Service\AndroidManagement;

class SetupAction extends \Google\Model
{
  protected $descriptionType = UserFacingMessage::class;
  protected $descriptionDataType = '';
  protected $launchAppType = LaunchAppAction::class;
  protected $launchAppDataType = '';
  protected $titleType = UserFacingMessage::class;
  protected $titleDataType = '';

  
  public function setDescription(UserFacingMessage $description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setLaunchApp(LaunchAppAction $launchApp)
  {
    $this->launchApp = $launchApp;
  }
  
  public function getLaunchApp()
  {
    return $this->launchApp;
  }
  
  public function setTitle(UserFacingMessage $title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(SetupAction::class, 'Google_Service_AndroidManagement_SetupAction');
