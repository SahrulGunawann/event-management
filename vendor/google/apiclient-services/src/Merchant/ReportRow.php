<?php


namespace Google\Service\Merchant;

class ReportRow extends \Google\Model
{
  protected $bestSellersBrandViewType = BestSellersBrandView::class;
  protected $bestSellersBrandViewDataType = '';
  protected $bestSellersProductClusterViewType = BestSellersProductClusterView::class;
  protected $bestSellersProductClusterViewDataType = '';
  protected $competitiveVisibilityBenchmarkViewType = CompetitiveVisibilityBenchmarkView::class;
  protected $competitiveVisibilityBenchmarkViewDataType = '';
  protected $competitiveVisibilityCompetitorViewType = CompetitiveVisibilityCompetitorView::class;
  protected $competitiveVisibilityCompetitorViewDataType = '';
  protected $competitiveVisibilityTopMerchantViewType = CompetitiveVisibilityTopMerchantView::class;
  protected $competitiveVisibilityTopMerchantViewDataType = '';
  protected $nonProductPerformanceViewType = NonProductPerformanceView::class;
  protected $nonProductPerformanceViewDataType = '';
  protected $priceCompetitivenessProductViewType = PriceCompetitivenessProductView::class;
  protected $priceCompetitivenessProductViewDataType = '';
  protected $priceInsightsProductViewType = PriceInsightsProductView::class;
  protected $priceInsightsProductViewDataType = '';
  protected $productPerformanceViewType = ProductPerformanceView::class;
  protected $productPerformanceViewDataType = '';
  protected $productViewType = ProductView::class;
  protected $productViewDataType = '';

  
  public function setBestSellersBrandView(BestSellersBrandView $bestSellersBrandView)
  {
    $this->bestSellersBrandView = $bestSellersBrandView;
  }
  
  public function getBestSellersBrandView()
  {
    return $this->bestSellersBrandView;
  }
  
  public function setBestSellersProductClusterView(BestSellersProductClusterView $bestSellersProductClusterView)
  {
    $this->bestSellersProductClusterView = $bestSellersProductClusterView;
  }
  
  public function getBestSellersProductClusterView()
  {
    return $this->bestSellersProductClusterView;
  }
  
  public function setCompetitiveVisibilityBenchmarkView(CompetitiveVisibilityBenchmarkView $competitiveVisibilityBenchmarkView)
  {
    $this->competitiveVisibilityBenchmarkView = $competitiveVisibilityBenchmarkView;
  }
  
  public function getCompetitiveVisibilityBenchmarkView()
  {
    return $this->competitiveVisibilityBenchmarkView;
  }
  
  public function setCompetitiveVisibilityCompetitorView(CompetitiveVisibilityCompetitorView $competitiveVisibilityCompetitorView)
  {
    $this->competitiveVisibilityCompetitorView = $competitiveVisibilityCompetitorView;
  }
  
  public function getCompetitiveVisibilityCompetitorView()
  {
    return $this->competitiveVisibilityCompetitorView;
  }
  
  public function setCompetitiveVisibilityTopMerchantView(CompetitiveVisibilityTopMerchantView $competitiveVisibilityTopMerchantView)
  {
    $this->competitiveVisibilityTopMerchantView = $competitiveVisibilityTopMerchantView;
  }
  
  public function getCompetitiveVisibilityTopMerchantView()
  {
    return $this->competitiveVisibilityTopMerchantView;
  }
  
  public function setNonProductPerformanceView(NonProductPerformanceView $nonProductPerformanceView)
  {
    $this->nonProductPerformanceView = $nonProductPerformanceView;
  }
  
  public function getNonProductPerformanceView()
  {
    return $this->nonProductPerformanceView;
  }
  
  public function setPriceCompetitivenessProductView(PriceCompetitivenessProductView $priceCompetitivenessProductView)
  {
    $this->priceCompetitivenessProductView = $priceCompetitivenessProductView;
  }
  
  public function getPriceCompetitivenessProductView()
  {
    return $this->priceCompetitivenessProductView;
  }
  
  public function setPriceInsightsProductView(PriceInsightsProductView $priceInsightsProductView)
  {
    $this->priceInsightsProductView = $priceInsightsProductView;
  }
  
  public function getPriceInsightsProductView()
  {
    return $this->priceInsightsProductView;
  }
  
  public function setProductPerformanceView(ProductPerformanceView $productPerformanceView)
  {
    $this->productPerformanceView = $productPerformanceView;
  }
  
  public function getProductPerformanceView()
  {
    return $this->productPerformanceView;
  }
  
  public function setProductView(ProductView $productView)
  {
    $this->productView = $productView;
  }
  
  public function getProductView()
  {
    return $this->productView;
  }
}


class_alias(ReportRow::class, 'Google_Service_Merchant_ReportRow');
