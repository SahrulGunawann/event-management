<?php


namespace Google\Service\Meet;

class AnonymousUser extends \Google\Model
{
  
  public $displayName;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
}


class_alias(AnonymousUser::class, 'Google_Service_Meet_AnonymousUser');
