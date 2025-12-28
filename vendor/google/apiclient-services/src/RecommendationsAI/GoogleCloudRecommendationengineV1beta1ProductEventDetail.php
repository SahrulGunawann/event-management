<?php


namespace Google\Service\RecommendationsAI;

class GoogleCloudRecommendationengineV1beta1ProductEventDetail extends \Google\Collection
{
  protected $collection_key = 'productDetails';
  
  public $cartId;
  
  public $listId;
  protected $pageCategoriesType = GoogleCloudRecommendationengineV1beta1CatalogItemCategoryHierarchy::class;
  protected $pageCategoriesDataType = 'array';
  protected $productDetailsType = GoogleCloudRecommendationengineV1beta1ProductDetail::class;
  protected $productDetailsDataType = 'array';
  protected $purchaseTransactionType = GoogleCloudRecommendationengineV1beta1PurchaseTransaction::class;
  protected $purchaseTransactionDataType = '';
  
  public $searchQuery;

  
  public function setCartId($cartId)
  {
    $this->cartId = $cartId;
  }
  
  public function getCartId()
  {
    return $this->cartId;
  }
  
  public function setListId($listId)
  {
    $this->listId = $listId;
  }
  
  public function getListId()
  {
    return $this->listId;
  }
  
  public function setPageCategories($pageCategories)
  {
    $this->pageCategories = $pageCategories;
  }
  
  public function getPageCategories()
  {
    return $this->pageCategories;
  }
  
  public function setProductDetails($productDetails)
  {
    $this->productDetails = $productDetails;
  }
  
  public function getProductDetails()
  {
    return $this->productDetails;
  }
  
  public function setPurchaseTransaction(GoogleCloudRecommendationengineV1beta1PurchaseTransaction $purchaseTransaction)
  {
    $this->purchaseTransaction = $purchaseTransaction;
  }
  
  public function getPurchaseTransaction()
  {
    return $this->purchaseTransaction;
  }
  
  public function setSearchQuery($searchQuery)
  {
    $this->searchQuery = $searchQuery;
  }
  
  public function getSearchQuery()
  {
    return $this->searchQuery;
  }
}


class_alias(GoogleCloudRecommendationengineV1beta1ProductEventDetail::class, 'Google_Service_RecommendationsAI_GoogleCloudRecommendationengineV1beta1ProductEventDetail');
