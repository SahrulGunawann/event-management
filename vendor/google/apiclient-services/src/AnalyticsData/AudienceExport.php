<?php


namespace Google\Service\AnalyticsData;

class AudienceExport extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_FAILED = 'FAILED';
  protected $collection_key = 'dimensions';
  
  public $audience;
  
  public $audienceDisplayName;
  
  public $beginCreatingTime;
  
  public $creationQuotaTokensCharged;
  protected $dimensionsType = V1betaAudienceDimension::class;
  protected $dimensionsDataType = 'array';
  
  public $errorMessage;
  
  public $name;
  
  public $percentageCompleted;
  
  public $rowCount;
  
  public $state;

  
  public function setAudience($audience)
  {
    $this->audience = $audience;
  }
  
  public function getAudience()
  {
    return $this->audience;
  }
  
  public function setAudienceDisplayName($audienceDisplayName)
  {
    $this->audienceDisplayName = $audienceDisplayName;
  }
  
  public function getAudienceDisplayName()
  {
    return $this->audienceDisplayName;
  }
  
  public function setBeginCreatingTime($beginCreatingTime)
  {
    $this->beginCreatingTime = $beginCreatingTime;
  }
  
  public function getBeginCreatingTime()
  {
    return $this->beginCreatingTime;
  }
  
  public function setCreationQuotaTokensCharged($creationQuotaTokensCharged)
  {
    $this->creationQuotaTokensCharged = $creationQuotaTokensCharged;
  }
  
  public function getCreationQuotaTokensCharged()
  {
    return $this->creationQuotaTokensCharged;
  }
  
  public function setDimensions($dimensions)
  {
    $this->dimensions = $dimensions;
  }
  
  public function getDimensions()
  {
    return $this->dimensions;
  }
  
  public function setErrorMessage($errorMessage)
  {
    $this->errorMessage = $errorMessage;
  }
  
  public function getErrorMessage()
  {
    return $this->errorMessage;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  public function setPercentageCompleted($percentageCompleted)
  {
    $this->percentageCompleted = $percentageCompleted;
  }
  public function getPercentageCompleted()
  {
    return $this->percentageCompleted;
  }
  
  public function setRowCount($rowCount)
  {
    $this->rowCount = $rowCount;
  }
  
  public function getRowCount()
  {
    return $this->rowCount;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(AudienceExport::class, 'Google_Service_AnalyticsData_AudienceExport');
