<?php


namespace Google\Service\Firestore;

class GoogleFirestoreAdminV1VectorConfig extends \Google\Model
{
  
  public $dimension;
  protected $flatType = GoogleFirestoreAdminV1FlatIndex::class;
  protected $flatDataType = '';

  
  public function setDimension($dimension)
  {
    $this->dimension = $dimension;
  }
  
  public function getDimension()
  {
    return $this->dimension;
  }
  
  public function setFlat(GoogleFirestoreAdminV1FlatIndex $flat)
  {
    $this->flat = $flat;
  }
  
  public function getFlat()
  {
    return $this->flat;
  }
}


class_alias(GoogleFirestoreAdminV1VectorConfig::class, 'Google_Service_Firestore_GoogleFirestoreAdminV1VectorConfig');
