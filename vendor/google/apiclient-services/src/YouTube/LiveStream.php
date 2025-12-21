<?php


namespace Google\Service\YouTube;

class LiveStream extends \Google\Model
{
  protected $cdnType = CdnSettings::class;
  protected $cdnDataType = '';
  protected $contentDetailsType = LiveStreamContentDetails::class;
  protected $contentDetailsDataType = '';
  
  public $etag;
  
  public $id;
  
  public $kind;
  protected $snippetType = LiveStreamSnippet::class;
  protected $snippetDataType = '';
  protected $statusType = LiveStreamStatus::class;
  protected $statusDataType = '';

  
  public function setCdn(CdnSettings $cdn)
  {
    $this->cdn = $cdn;
  }
  
  public function getCdn()
  {
    return $this->cdn;
  }
  
  public function setContentDetails(LiveStreamContentDetails $contentDetails)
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
  
  public function setSnippet(LiveStreamSnippet $snippet)
  {
    $this->snippet = $snippet;
  }
  
  public function getSnippet()
  {
    return $this->snippet;
  }
  
  public function setStatus(LiveStreamStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(LiveStream::class, 'Google_Service_YouTube_LiveStream');
