<?php


namespace Google\Service\Firestore;

class GoogleFirestoreAdminV1IndexConfig extends \Google\Collection
{
  protected $collection_key = 'indexes';
  
  public $ancestorField;
  protected $indexesType = GoogleFirestoreAdminV1Index::class;
  protected $indexesDataType = 'array';
  
  public $reverting;
  
  public $usesAncestorConfig;

  
  public function setAncestorField($ancestorField)
  {
    $this->ancestorField = $ancestorField;
  }
  
  public function getAncestorField()
  {
    return $this->ancestorField;
  }
  
  public function setIndexes($indexes)
  {
    $this->indexes = $indexes;
  }
  
  public function getIndexes()
  {
    return $this->indexes;
  }
  
  public function setReverting($reverting)
  {
    $this->reverting = $reverting;
  }
  
  public function getReverting()
  {
    return $this->reverting;
  }
  
  public function setUsesAncestorConfig($usesAncestorConfig)
  {
    $this->usesAncestorConfig = $usesAncestorConfig;
  }
  
  public function getUsesAncestorConfig()
  {
    return $this->usesAncestorConfig;
  }
}


class_alias(GoogleFirestoreAdminV1IndexConfig::class, 'Google_Service_Firestore_GoogleFirestoreAdminV1IndexConfig');
