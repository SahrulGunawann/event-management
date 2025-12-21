<?php


namespace Google\Service\YouTube;

class ChannelSection extends \Google\Model
{
  protected $contentDetailsType = ChannelSectionContentDetails::class;
  protected $contentDetailsDataType = '';
  
  public $etag;
  
  public $id;
  
  public $kind;
  protected $localizationsType = ChannelSectionLocalization::class;
  protected $localizationsDataType = 'map';
  protected $snippetType = ChannelSectionSnippet::class;
  protected $snippetDataType = '';
  protected $targetingType = ChannelSectionTargeting::class;
  protected $targetingDataType = '';

  
  public function setContentDetails(ChannelSectionContentDetails $contentDetails)
  {
    $this->contentDetails = $contentDetails;
  }
  
  public function getContentDetails()
  {
    return $this->contentDetails;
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
  
  public function setSnippet(ChannelSectionSnippet $snippet)
  {
    $this->snippet = $snippet;
  }
  
  public function getSnippet()
  {
    return $this->snippet;
  }
  
  public function setTargeting(ChannelSectionTargeting $targeting)
  {
    $this->targeting = $targeting;
  }
  
  public function getTargeting()
  {
    return $this->targeting;
  }
}


class_alias(ChannelSection::class, 'Google_Service_YouTube_ChannelSection');
