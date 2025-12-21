<?php


namespace Google\Service\Compute;

class BfdStatusPacketCounts extends \Google\Model
{
  
  public $numRx;
  
  public $numRxRejected;
  
  public $numRxSuccessful;
  
  public $numTx;

  
  public function setNumRx($numRx)
  {
    $this->numRx = $numRx;
  }
  
  public function getNumRx()
  {
    return $this->numRx;
  }
  
  public function setNumRxRejected($numRxRejected)
  {
    $this->numRxRejected = $numRxRejected;
  }
  
  public function getNumRxRejected()
  {
    return $this->numRxRejected;
  }
  
  public function setNumRxSuccessful($numRxSuccessful)
  {
    $this->numRxSuccessful = $numRxSuccessful;
  }
  
  public function getNumRxSuccessful()
  {
    return $this->numRxSuccessful;
  }
  
  public function setNumTx($numTx)
  {
    $this->numTx = $numTx;
  }
  
  public function getNumTx()
  {
    return $this->numTx;
  }
}


class_alias(BfdStatusPacketCounts::class, 'Google_Service_Compute_BfdStatusPacketCounts');
