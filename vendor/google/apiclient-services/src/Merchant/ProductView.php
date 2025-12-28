<?php


namespace Google\Service\Merchant;

class ProductView extends \Google\Collection
{
  protected $collection_key = 'itemIssues';
  
  public $aggregatedReportingContextStatus;
  
  public $availability;
  
  public $brand;
  
  public $categoryL1;
  
  public $categoryL2;
  
  public $categoryL3;
  
  public $categoryL4;
  
  public $categoryL5;
  
  public $channel;
  
  public $clickPotential;
  
  public $clickPotentialRank;
  
  public $condition;
  
  public $creationTime;
  protected $expirationDateType = Date::class;
  protected $expirationDateDataType = '';
  
  public $feedLabel;
  
  public $gtin;
  
  public $id;
  
  public $itemGroupId;
  protected $itemIssuesType = ItemIssue::class;
  protected $itemIssuesDataType = 'array';
  
  public $languageCode;
  
  public $offerId;
  protected $priceType = Price::class;
  protected $priceDataType = '';
  
  public $productTypeL1;
  
  public $productTypeL2;
  
  public $productTypeL3;
  
  public $productTypeL4;
  
  public $productTypeL5;
  
  public $shippingLabel;
  
  public $thumbnailLink;
  
  public $title;

  
  public function setAggregatedReportingContextStatus($aggregatedReportingContextStatus)
  {
    $this->aggregatedReportingContextStatus = $aggregatedReportingContextStatus;
  }
  
  public function getAggregatedReportingContextStatus()
  {
    return $this->aggregatedReportingContextStatus;
  }
  
  public function setAvailability($availability)
  {
    $this->availability = $availability;
  }
  
  public function getAvailability()
  {
    return $this->availability;
  }
  
  public function setBrand($brand)
  {
    $this->brand = $brand;
  }
  
  public function getBrand()
  {
    return $this->brand;
  }
  
  public function setCategoryL1($categoryL1)
  {
    $this->categoryL1 = $categoryL1;
  }
  
  public function getCategoryL1()
  {
    return $this->categoryL1;
  }
  
  public function setCategoryL2($categoryL2)
  {
    $this->categoryL2 = $categoryL2;
  }
  
  public function getCategoryL2()
  {
    return $this->categoryL2;
  }
  
  public function setCategoryL3($categoryL3)
  {
    $this->categoryL3 = $categoryL3;
  }
  
  public function getCategoryL3()
  {
    return $this->categoryL3;
  }
  
  public function setCategoryL4($categoryL4)
  {
    $this->categoryL4 = $categoryL4;
  }
  
  public function getCategoryL4()
  {
    return $this->categoryL4;
  }
  
  public function setCategoryL5($categoryL5)
  {
    $this->categoryL5 = $categoryL5;
  }
  
  public function getCategoryL5()
  {
    return $this->categoryL5;
  }
  
  public function setChannel($channel)
  {
    $this->channel = $channel;
  }
  
  public function getChannel()
  {
    return $this->channel;
  }
  
  public function setClickPotential($clickPotential)
  {
    $this->clickPotential = $clickPotential;
  }
  
  public function getClickPotential()
  {
    return $this->clickPotential;
  }
  
  public function setClickPotentialRank($clickPotentialRank)
  {
    $this->clickPotentialRank = $clickPotentialRank;
  }
  
  public function getClickPotentialRank()
  {
    return $this->clickPotentialRank;
  }
  
  public function setCondition($condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
  
  public function setCreationTime($creationTime)
  {
    $this->creationTime = $creationTime;
  }
  
  public function getCreationTime()
  {
    return $this->creationTime;
  }
  
  public function setExpirationDate(Date $expirationDate)
  {
    $this->expirationDate = $expirationDate;
  }
  
  public function getExpirationDate()
  {
    return $this->expirationDate;
  }
  
  public function setFeedLabel($feedLabel)
  {
    $this->feedLabel = $feedLabel;
  }
  
  public function getFeedLabel()
  {
    return $this->feedLabel;
  }
  
  public function setGtin($gtin)
  {
    $this->gtin = $gtin;
  }
  
  public function getGtin()
  {
    return $this->gtin;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setItemGroupId($itemGroupId)
  {
    $this->itemGroupId = $itemGroupId;
  }
  
  public function getItemGroupId()
  {
    return $this->itemGroupId;
  }
  
  public function setItemIssues($itemIssues)
  {
    $this->itemIssues = $itemIssues;
  }
  
  public function getItemIssues()
  {
    return $this->itemIssues;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setOfferId($offerId)
  {
    $this->offerId = $offerId;
  }
  
  public function getOfferId()
  {
    return $this->offerId;
  }
  
  public function setPrice(Price $price)
  {
    $this->price = $price;
  }
  
  public function getPrice()
  {
    return $this->price;
  }
  
  public function setProductTypeL1($productTypeL1)
  {
    $this->productTypeL1 = $productTypeL1;
  }
  
  public function getProductTypeL1()
  {
    return $this->productTypeL1;
  }
  
  public function setProductTypeL2($productTypeL2)
  {
    $this->productTypeL2 = $productTypeL2;
  }
  
  public function getProductTypeL2()
  {
    return $this->productTypeL2;
  }
  
  public function setProductTypeL3($productTypeL3)
  {
    $this->productTypeL3 = $productTypeL3;
  }
  
  public function getProductTypeL3()
  {
    return $this->productTypeL3;
  }
  
  public function setProductTypeL4($productTypeL4)
  {
    $this->productTypeL4 = $productTypeL4;
  }
  
  public function getProductTypeL4()
  {
    return $this->productTypeL4;
  }
  
  public function setProductTypeL5($productTypeL5)
  {
    $this->productTypeL5 = $productTypeL5;
  }
  
  public function getProductTypeL5()
  {
    return $this->productTypeL5;
  }
  
  public function setShippingLabel($shippingLabel)
  {
    $this->shippingLabel = $shippingLabel;
  }
  
  public function getShippingLabel()
  {
    return $this->shippingLabel;
  }
  
  public function setThumbnailLink($thumbnailLink)
  {
    $this->thumbnailLink = $thumbnailLink;
  }
  
  public function getThumbnailLink()
  {
    return $this->thumbnailLink;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(ProductView::class, 'Google_Service_Merchant_ProductView');
