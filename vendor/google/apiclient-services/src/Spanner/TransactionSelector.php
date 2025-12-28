<?php


namespace Google\Service\Spanner;

class TransactionSelector extends \Google\Model
{
  protected $beginType = TransactionOptions::class;
  protected $beginDataType = '';
  
  public $id;
  protected $singleUseType = TransactionOptions::class;
  protected $singleUseDataType = '';

  
  public function setBegin(TransactionOptions $begin)
  {
    $this->begin = $begin;
  }
  
  public function getBegin()
  {
    return $this->begin;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setSingleUse(TransactionOptions $singleUse)
  {
    $this->singleUse = $singleUse;
  }
  
  public function getSingleUse()
  {
    return $this->singleUse;
  }
}


class_alias(TransactionSelector::class, 'Google_Service_Spanner_TransactionSelector');
