<?php


namespace Google\Service\ShoppingContent;

class ReportRow extends \Google\Model
{
  protected $bestSellersType = BestSellers::class;
  protected $bestSellersDataType = '';
  protected $brandType = Brand::class;
  protected $brandDataType = '';
  protected $competitiveVisibilityType = CompetitiveVisibility::class;
  protected $competitiveVisibilityDataType = '';
  protected $metricsType = Metrics::class;
  protected $metricsDataType = '';
  protected $priceCompetitivenessType = PriceCompetitiveness::class;
  protected $priceCompetitivenessDataType = '';
  protected $priceInsightsType = PriceInsights::class;
  protected $priceInsightsDataType = '';
  protected $productClusterType = ProductCluster::class;
  protected $productClusterDataType = '';
  protected $productViewType = ProductView::class;
  protected $productViewDataType = '';
  protected $segmentsType = Segments::class;
  protected $segmentsDataType = '';
  protected $topicTrendsType = TopicTrends::class;
  protected $topicTrendsDataType = '';

  
  public function setBestSellers(BestSellers $bestSellers)
  {
    $this->bestSellers = $bestSellers;
  }
  
  public function getBestSellers()
  {
    return $this->bestSellers;
  }
  
  public function setBrand(Brand $brand)
  {
    $this->brand = $brand;
  }
  
  public function getBrand()
  {
    return $this->brand;
  }
  
  public function setCompetitiveVisibility(CompetitiveVisibility $competitiveVisibility)
  {
    $this->competitiveVisibility = $competitiveVisibility;
  }
  
  public function getCompetitiveVisibility()
  {
    return $this->competitiveVisibility;
  }
  
  public function setMetrics(Metrics $metrics)
  {
    $this->metrics = $metrics;
  }
  
  public function getMetrics()
  {
    return $this->metrics;
  }
  
  public function setPriceCompetitiveness(PriceCompetitiveness $priceCompetitiveness)
  {
    $this->priceCompetitiveness = $priceCompetitiveness;
  }
  
  public function getPriceCompetitiveness()
  {
    return $this->priceCompetitiveness;
  }
  
  public function setPriceInsights(PriceInsights $priceInsights)
  {
    $this->priceInsights = $priceInsights;
  }
  
  public function getPriceInsights()
  {
    return $this->priceInsights;
  }
  
  public function setProductCluster(ProductCluster $productCluster)
  {
    $this->productCluster = $productCluster;
  }
  
  public function getProductCluster()
  {
    return $this->productCluster;
  }
  
  public function setProductView(ProductView $productView)
  {
    $this->productView = $productView;
  }
  
  public function getProductView()
  {
    return $this->productView;
  }
  
  public function setSegments(Segments $segments)
  {
    $this->segments = $segments;
  }
  
  public function getSegments()
  {
    return $this->segments;
  }
  
  public function setTopicTrends(TopicTrends $topicTrends)
  {
    $this->topicTrends = $topicTrends;
  }
  
  public function getTopicTrends()
  {
    return $this->topicTrends;
  }
}


class_alias(ReportRow::class, 'Google_Service_ShoppingContent_ReportRow');
