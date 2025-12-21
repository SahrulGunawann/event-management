<?php


namespace Google\Service\Firestore;

class GoogleFirestoreAdminV1ResourceIdentity extends \Google\Model
{
  
  public $principal;

  
  public function setPrincipal($principal)
  {
    $this->principal = $principal;
  }
  
  public function getPrincipal()
  {
    return $this->principal;
  }
}


class_alias(GoogleFirestoreAdminV1ResourceIdentity::class, 'Google_Service_Firestore_GoogleFirestoreAdminV1ResourceIdentity');
