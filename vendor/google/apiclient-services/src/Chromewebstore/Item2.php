<?php


namespace Google\Service\Chromewebstore;

class Item2 extends \Google\Collection
{
  protected $collection_key = 'statusDetail';
  protected $internal_gapi_mappings = [
        "itemId" => "item_id",
  ];
  
  public $itemId;
  
  public $kind;
  
  public $status;
  
  public $statusDetail;

  
  public function setItemId($itemId)
  {
    $this->itemId = $itemId;
  }
  
  public function getItemId()
  {
    return $this->itemId;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setStatusDetail($statusDetail)
  {
    $this->statusDetail = $statusDetail;
  }
  
  public function getStatusDetail()
  {
    return $this->statusDetail;
  }
}


class_alias(Item2::class, 'Google_Service_Chromewebstore_Item2');
