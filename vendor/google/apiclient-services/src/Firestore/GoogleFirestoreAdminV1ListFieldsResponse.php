<?php


namespace Google\Service\Firestore;

class GoogleFirestoreAdminV1ListFieldsResponse extends \Google\Collection
{
  protected $collection_key = 'fields';
  protected $fieldsType = GoogleFirestoreAdminV1Field::class;
  protected $fieldsDataType = 'array';
  
  public $nextPageToken;

  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleFirestoreAdminV1ListFieldsResponse::class, 'Google_Service_Firestore_GoogleFirestoreAdminV1ListFieldsResponse');
