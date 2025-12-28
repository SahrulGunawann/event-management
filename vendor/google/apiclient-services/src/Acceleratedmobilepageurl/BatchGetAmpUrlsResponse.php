<?php


namespace Google\Service\Acceleratedmobilepageurl;

class BatchGetAmpUrlsResponse extends \Google\Collection
{
  protected $collection_key = 'urlErrors';
  protected $ampUrlsType = AmpUrl::class;
  protected $ampUrlsDataType = 'array';
  protected $urlErrorsType = AmpUrlError::class;
  protected $urlErrorsDataType = 'array';

  
  public function setAmpUrls($ampUrls)
  {
    $this->ampUrls = $ampUrls;
  }
  
  public function getAmpUrls()
  {
    return $this->ampUrls;
  }
  
  public function setUrlErrors($urlErrors)
  {
    $this->urlErrors = $urlErrors;
  }
  
  public function getUrlErrors()
  {
    return $this->urlErrors;
  }
}


class_alias(BatchGetAmpUrlsResponse::class, 'Google_Service_Acceleratedmobilepageurl_BatchGetAmpUrlsResponse');
