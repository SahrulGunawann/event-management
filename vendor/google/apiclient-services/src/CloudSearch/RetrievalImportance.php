<?php


namespace Google\Service\CloudSearch;

class RetrievalImportance extends \Google\Model
{
  
  public const IMPORTANCE_DEFAULT = 'DEFAULT';
  
  public const IMPORTANCE_HIGHEST = 'HIGHEST';
  
  public const IMPORTANCE_HIGH = 'HIGH';
  
  public const IMPORTANCE_LOW = 'LOW';
  
  public const IMPORTANCE_NONE = 'NONE';
  
  public $importance;

  
  public function setImportance($importance)
  {
    $this->importance = $importance;
  }
  
  public function getImportance()
  {
    return $this->importance;
  }
}


class_alias(RetrievalImportance::class, 'Google_Service_CloudSearch_RetrievalImportance');
