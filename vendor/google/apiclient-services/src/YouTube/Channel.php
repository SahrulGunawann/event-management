<?php


namespace Google\Service\YouTube;

class Channel extends \Google\Model
{
  protected $auditDetailsType = ChannelAuditDetails::class;
  protected $auditDetailsDataType = '';
  protected $brandingSettingsType = ChannelBrandingSettings::class;
  protected $brandingSettingsDataType = '';
  protected $contentDetailsType = ChannelContentDetails::class;
  protected $contentDetailsDataType = '';
  protected $contentOwnerDetailsType = ChannelContentOwnerDetails::class;
  protected $contentOwnerDetailsDataType = '';
  protected $conversionPingsType = ChannelConversionPings::class;
  protected $conversionPingsDataType = '';
  
  public $etag;
  
  public $id;
  
  public $kind;
  protected $localizationsType = ChannelLocalization::class;
  protected $localizationsDataType = 'map';
  protected $snippetType = ChannelSnippet::class;
  protected $snippetDataType = '';
  protected $statisticsType = ChannelStatistics::class;
  protected $statisticsDataType = '';
  protected $statusType = ChannelStatus::class;
  protected $statusDataType = '';
  protected $topicDetailsType = ChannelTopicDetails::class;
  protected $topicDetailsDataType = '';

  
  public function setAuditDetails(ChannelAuditDetails $auditDetails)
  {
    $this->auditDetails = $auditDetails;
  }
  
  public function getAuditDetails()
  {
    return $this->auditDetails;
  }
  
  public function setBrandingSettings(ChannelBrandingSettings $brandingSettings)
  {
    $this->brandingSettings = $brandingSettings;
  }
  
  public function getBrandingSettings()
  {
    return $this->brandingSettings;
  }
  
  public function setContentDetails(ChannelContentDetails $contentDetails)
  {
    $this->contentDetails = $contentDetails;
  }
  
  public function getContentDetails()
  {
    return $this->contentDetails;
  }
  
  public function setContentOwnerDetails(ChannelContentOwnerDetails $contentOwnerDetails)
  {
    $this->contentOwnerDetails = $contentOwnerDetails;
  }
  
  public function getContentOwnerDetails()
  {
    return $this->contentOwnerDetails;
  }
  
  public function setConversionPings(ChannelConversionPings $conversionPings)
  {
    $this->conversionPings = $conversionPings;
  }
  
  public function getConversionPings()
  {
    return $this->conversionPings;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLocalizations($localizations)
  {
    $this->localizations = $localizations;
  }
  
  public function getLocalizations()
  {
    return $this->localizations;
  }
  
  public function setSnippet(ChannelSnippet $snippet)
  {
    $this->snippet = $snippet;
  }
  
  public function getSnippet()
  {
    return $this->snippet;
  }
  
  public function setStatistics(ChannelStatistics $statistics)
  {
    $this->statistics = $statistics;
  }
  
  public function getStatistics()
  {
    return $this->statistics;
  }
  
  public function setStatus(ChannelStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setTopicDetails(ChannelTopicDetails $topicDetails)
  {
    $this->topicDetails = $topicDetails;
  }
  
  public function getTopicDetails()
  {
    return $this->topicDetails;
  }
}


class_alias(Channel::class, 'Google_Service_YouTube_Channel');
