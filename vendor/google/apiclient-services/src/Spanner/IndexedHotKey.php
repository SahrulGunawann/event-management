<?php


namespace Google\Service\Spanner;

class IndexedHotKey extends \Google\Model
{
  
  public $sparseHotKeys;

  
  public function setSparseHotKeys($sparseHotKeys)
  {
    $this->sparseHotKeys = $sparseHotKeys;
  }
  
  public function getSparseHotKeys()
  {
    return $this->sparseHotKeys;
  }
}


class_alias(IndexedHotKey::class, 'Google_Service_Spanner_IndexedHotKey');
