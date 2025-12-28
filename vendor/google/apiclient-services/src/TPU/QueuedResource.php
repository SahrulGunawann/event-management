<?php


namespace Google\Service\TPU;

class QueuedResource extends \Google\Model
{
  
  public $createTime;
  protected $guaranteedType = Guaranteed::class;
  protected $guaranteedDataType = '';
  
  public $name;
  protected $queueingPolicyType = QueueingPolicy::class;
  protected $queueingPolicyDataType = '';
  
  public $reservationName;
  protected $spotType = Spot::class;
  protected $spotDataType = '';
  protected $stateType = QueuedResourceState::class;
  protected $stateDataType = '';
  protected $tpuType = Tpu::class;
  protected $tpuDataType = '';

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setGuaranteed(Guaranteed $guaranteed)
  {
    $this->guaranteed = $guaranteed;
  }
  
  public function getGuaranteed()
  {
    return $this->guaranteed;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setQueueingPolicy(QueueingPolicy $queueingPolicy)
  {
    $this->queueingPolicy = $queueingPolicy;
  }
  
  public function getQueueingPolicy()
  {
    return $this->queueingPolicy;
  }
  
  public function setReservationName($reservationName)
  {
    $this->reservationName = $reservationName;
  }
  
  public function getReservationName()
  {
    return $this->reservationName;
  }
  
  public function setSpot(Spot $spot)
  {
    $this->spot = $spot;
  }
  
  public function getSpot()
  {
    return $this->spot;
  }
  
  public function setState(QueuedResourceState $state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTpu(Tpu $tpu)
  {
    $this->tpu = $tpu;
  }
  
  public function getTpu()
  {
    return $this->tpu;
  }
}


class_alias(QueuedResource::class, 'Google_Service_TPU_QueuedResource');
