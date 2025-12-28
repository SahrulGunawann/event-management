<?php


namespace Google\Service\AndroidPublisher;

class OrderHistory extends \Google\Collection
{
  protected $collection_key = 'partialRefundEvents';
  protected $cancellationEventType = CancellationEvent::class;
  protected $cancellationEventDataType = '';
  protected $partialRefundEventsType = PartialRefundEvent::class;
  protected $partialRefundEventsDataType = 'array';
  protected $processedEventType = ProcessedEvent::class;
  protected $processedEventDataType = '';
  protected $refundEventType = RefundEvent::class;
  protected $refundEventDataType = '';

  
  public function setCancellationEvent(CancellationEvent $cancellationEvent)
  {
    $this->cancellationEvent = $cancellationEvent;
  }
  
  public function getCancellationEvent()
  {
    return $this->cancellationEvent;
  }
  
  public function setPartialRefundEvents($partialRefundEvents)
  {
    $this->partialRefundEvents = $partialRefundEvents;
  }
  
  public function getPartialRefundEvents()
  {
    return $this->partialRefundEvents;
  }
  
  public function setProcessedEvent(ProcessedEvent $processedEvent)
  {
    $this->processedEvent = $processedEvent;
  }
  
  public function getProcessedEvent()
  {
    return $this->processedEvent;
  }
  
  public function setRefundEvent(RefundEvent $refundEvent)
  {
    $this->refundEvent = $refundEvent;
  }
  
  public function getRefundEvent()
  {
    return $this->refundEvent;
  }
}


class_alias(OrderHistory::class, 'Google_Service_AndroidPublisher_OrderHistory');
