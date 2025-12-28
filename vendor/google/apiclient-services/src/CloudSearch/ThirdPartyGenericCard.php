<?php


namespace Google\Service\CloudSearch;

class ThirdPartyGenericCard extends \Google\Model
{
  
  public $cardId;
  
  public $category;
  protected $contentType = Content::class;
  protected $contentDataType = '';
  protected $contextType = Context::class;
  protected $contextDataType = '';
  
  public $isDismissible;
  
  public $priority;

  
  public function setCardId($cardId)
  {
    $this->cardId = $cardId;
  }
  
  public function getCardId()
  {
    return $this->cardId;
  }
  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setContent(Content $content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setContext(Context $context)
  {
    $this->context = $context;
  }
  
  public function getContext()
  {
    return $this->context;
  }
  
  public function setIsDismissible($isDismissible)
  {
    $this->isDismissible = $isDismissible;
  }
  
  public function getIsDismissible()
  {
    return $this->isDismissible;
  }
  
  public function setPriority($priority)
  {
    $this->priority = $priority;
  }
  
  public function getPriority()
  {
    return $this->priority;
  }
}


class_alias(ThirdPartyGenericCard::class, 'Google_Service_CloudSearch_ThirdPartyGenericCard');
