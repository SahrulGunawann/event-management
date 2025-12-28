<?php


namespace Google\Service\FactCheckTools;

class GoogleFactcheckingFactchecktoolsV1alpha1ClaimReviewMarkupPage extends \Google\Collection
{
  protected $collection_key = 'claimReviewMarkups';
  protected $claimReviewAuthorType = GoogleFactcheckingFactchecktoolsV1alpha1ClaimReviewAuthor::class;
  protected $claimReviewAuthorDataType = '';
  protected $claimReviewMarkupsType = GoogleFactcheckingFactchecktoolsV1alpha1ClaimReviewMarkup::class;
  protected $claimReviewMarkupsDataType = 'array';
  
  public $name;
  
  public $pageUrl;
  
  public $publishDate;
  
  public $versionId;

  
  public function setClaimReviewAuthor(GoogleFactcheckingFactchecktoolsV1alpha1ClaimReviewAuthor $claimReviewAuthor)
  {
    $this->claimReviewAuthor = $claimReviewAuthor;
  }
  
  public function getClaimReviewAuthor()
  {
    return $this->claimReviewAuthor;
  }
  
  public function setClaimReviewMarkups($claimReviewMarkups)
  {
    $this->claimReviewMarkups = $claimReviewMarkups;
  }
  
  public function getClaimReviewMarkups()
  {
    return $this->claimReviewMarkups;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPageUrl($pageUrl)
  {
    $this->pageUrl = $pageUrl;
  }
  
  public function getPageUrl()
  {
    return $this->pageUrl;
  }
  
  public function setPublishDate($publishDate)
  {
    $this->publishDate = $publishDate;
  }
  
  public function getPublishDate()
  {
    return $this->publishDate;
  }
  
  public function setVersionId($versionId)
  {
    $this->versionId = $versionId;
  }
  
  public function getVersionId()
  {
    return $this->versionId;
  }
}


class_alias(GoogleFactcheckingFactchecktoolsV1alpha1ClaimReviewMarkupPage::class, 'Google_Service_FactCheckTools_GoogleFactcheckingFactchecktoolsV1alpha1ClaimReviewMarkupPage');
