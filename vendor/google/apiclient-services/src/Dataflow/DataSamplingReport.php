<?php


namespace Google\Service\Dataflow;

class DataSamplingReport extends \Google\Model
{
  
  public $bytesWrittenDelta;
  
  public $elementsSampledBytes;
  
  public $elementsSampledCount;
  
  public $exceptionsSampledCount;
  
  public $pcollectionsSampledCount;
  
  public $persistenceErrorsCount;
  
  public $translationErrorsCount;

  
  public function setBytesWrittenDelta($bytesWrittenDelta)
  {
    $this->bytesWrittenDelta = $bytesWrittenDelta;
  }
  
  public function getBytesWrittenDelta()
  {
    return $this->bytesWrittenDelta;
  }
  
  public function setElementsSampledBytes($elementsSampledBytes)
  {
    $this->elementsSampledBytes = $elementsSampledBytes;
  }
  
  public function getElementsSampledBytes()
  {
    return $this->elementsSampledBytes;
  }
  
  public function setElementsSampledCount($elementsSampledCount)
  {
    $this->elementsSampledCount = $elementsSampledCount;
  }
  
  public function getElementsSampledCount()
  {
    return $this->elementsSampledCount;
  }
  
  public function setExceptionsSampledCount($exceptionsSampledCount)
  {
    $this->exceptionsSampledCount = $exceptionsSampledCount;
  }
  
  public function getExceptionsSampledCount()
  {
    return $this->exceptionsSampledCount;
  }
  
  public function setPcollectionsSampledCount($pcollectionsSampledCount)
  {
    $this->pcollectionsSampledCount = $pcollectionsSampledCount;
  }
  
  public function getPcollectionsSampledCount()
  {
    return $this->pcollectionsSampledCount;
  }
  
  public function setPersistenceErrorsCount($persistenceErrorsCount)
  {
    $this->persistenceErrorsCount = $persistenceErrorsCount;
  }
  
  public function getPersistenceErrorsCount()
  {
    return $this->persistenceErrorsCount;
  }
  
  public function setTranslationErrorsCount($translationErrorsCount)
  {
    $this->translationErrorsCount = $translationErrorsCount;
  }
  
  public function getTranslationErrorsCount()
  {
    return $this->translationErrorsCount;
  }
}


class_alias(DataSamplingReport::class, 'Google_Service_Dataflow_DataSamplingReport');
