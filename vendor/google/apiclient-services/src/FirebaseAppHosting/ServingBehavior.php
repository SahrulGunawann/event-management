<?php


namespace Google\Service\FirebaseAppHosting;

class ServingBehavior extends \Google\Model
{
  protected $redirectType = Redirect::class;
  protected $redirectDataType = '';

  
  public function setRedirect(Redirect $redirect)
  {
    $this->redirect = $redirect;
  }
  
  public function getRedirect()
  {
    return $this->redirect;
  }
}


class_alias(ServingBehavior::class, 'Google_Service_FirebaseAppHosting_ServingBehavior');
