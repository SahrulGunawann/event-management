<?php


namespace Google\Service\Libraryagent;

class GoogleExampleLibraryagentV1Shelf extends \Google\Model
{
  
  public $name;
  
  public $theme;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTheme($theme)
  {
    $this->theme = $theme;
  }
  
  public function getTheme()
  {
    return $this->theme;
  }
}


class_alias(GoogleExampleLibraryagentV1Shelf::class, 'Google_Service_Libraryagent_GoogleExampleLibraryagentV1Shelf');
