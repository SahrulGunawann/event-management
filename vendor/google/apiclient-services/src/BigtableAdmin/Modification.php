<?php


namespace Google\Service\BigtableAdmin;

class Modification extends \Google\Model
{
  protected $createType = ColumnFamily::class;
  protected $createDataType = '';
  
  public $drop;
  
  public $id;
  protected $updateType = ColumnFamily::class;
  protected $updateDataType = '';
  
  public $updateMask;

  
  public function setCreate(ColumnFamily $create)
  {
    $this->create = $create;
  }
  
  public function getCreate()
  {
    return $this->create;
  }
  
  public function setDrop($drop)
  {
    $this->drop = $drop;
  }
  
  public function getDrop()
  {
    return $this->drop;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setUpdate(ColumnFamily $update)
  {
    $this->update = $update;
  }
  
  public function getUpdate()
  {
    return $this->update;
  }
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
}


class_alias(Modification::class, 'Google_Service_BigtableAdmin_Modification');
