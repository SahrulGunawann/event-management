<?php


namespace Google\Service\Compute;

class Tags extends \Google\Collection
{
  protected $collection_key = 'items';
  
  public $fingerprint;
  
  public $items;

  
  public function setFingerprint($fingerprint)
  {
    $this->fingerprint = $fingerprint;
  }
  
  public function getFingerprint()
  {
    return $this->fingerprint;
  }
  
  public function setItems($items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
  }
}


class_alias(Tags::class, 'Google_Service_Compute_Tags');
