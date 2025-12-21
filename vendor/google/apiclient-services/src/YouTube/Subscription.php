<?php


namespace Google\Service\YouTube;

class Subscription extends \Google\Model
{
  protected $contentDetailsType = SubscriptionContentDetails::class;
  protected $contentDetailsDataType = '';
  
  public $etag;
  
  public $id;
  
  public $kind;
  protected $snippetType = SubscriptionSnippet::class;
  protected $snippetDataType = '';
  protected $subscriberSnippetType = SubscriptionSubscriberSnippet::class;
  protected $subscriberSnippetDataType = '';

  
  public function setContentDetails(SubscriptionContentDetails $contentDetails)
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
  
  public function setSnippet(SubscriptionSnippet $snippet)
  {
    $this->snippet = $snippet;
  }
  
  public function getSnippet()
  {
    return $this->snippet;
  }
  
  public function setSubscriberSnippet(SubscriptionSubscriberSnippet $subscriberSnippet)
  {
    $this->subscriberSnippet = $subscriberSnippet;
  }
  
  public function getSubscriberSnippet()
  {
    return $this->subscriberSnippet;
  }
}


class_alias(Subscription::class, 'Google_Service_YouTube_Subscription');
