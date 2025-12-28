<?php


namespace Google\Service\PolyService;

class StartAssetImportResponse extends \Google\Collection
{
  protected $collection_key = 'assetImportMessages';
  
  public $assetId;
  
  public $assetImportId;
  
  public $assetImportMessages;
  protected $assetImportMessagesType = AssetImportMessage::class;
  protected $assetImportMessagesDataType = 'array';
  
  public $publishUrl;

  
  public function setAssetId($assetId)
  {
    $this->assetId = $assetId;
  }
  
  public function getAssetId()
  {
    return $this->assetId;
  }
  
  public function setAssetImportId($assetImportId)
  {
    $this->assetImportId = $assetImportId;
  }
  
  public function getAssetImportId()
  {
    return $this->assetImportId;
  }
  
  public function setAssetImportMessages($assetImportMessages)
  {
    $this->assetImportMessages = $assetImportMessages;
  }
  
  public function getAssetImportMessages()
  {
    return $this->assetImportMessages;
  }
  
  public function setPublishUrl($publishUrl)
  {
    $this->publishUrl = $publishUrl;
  }
  
  public function getPublishUrl()
  {
    return $this->publishUrl;
  }
}


class_alias(StartAssetImportResponse::class, 'Google_Service_PolyService_StartAssetImportResponse');
