<?php defined('APP') or die("Accesso negato"); ?>
<!-- TITLE -->
<div class="h3 text-center">Become Seller</div>
  <!-- termini di servizio -->

<div class="d-sm-flex d-md-block d-xxl-flex justify-content-center">
  <div class="overflow-auto p-3 mb-3 me-sm-3 bg-light rounded" style="max-width: 50%; max-height: 60vh;">
    <p>
      TERMS OF SERVICE FOR SELLERS
    
      Last updated: today
    
      Welcome to Astavanza, an online auction platform that allows users to buy and sell goods through a competitive bidding system. Before you can operate as a seller on our platform, you must carefully read and accept the following Terms of Service. Violating these terms may result in the suspension or closure of your account.
    </p>
  
    <p>
      1. REQUIREMENTS FOR SELLER REGISTRATION
      To sell on the Platform, the user must meet the following requirements: 
      Be at least 18 years old or the minimum legal age required by the legislation of their country of residence.
      Create an account by providing truthful and complete information, including name, email address, and a valid payment method.
      Agree to comply with all applicable laws and regulations governing online commerce.
      Have a valid payment method linked for receiving funds from sales.
      Accept and adhere to the rules of our community and the platform's code of conduct.
    </p>
    
    <p>
      2. SELLER RESPONSIBILITIES
      The Seller agrees to:
      Ensure that all auctioned items match the provided description and are in adequate condition for sale.  
      Not post misleading, false, or deceptive listings.
      Ensure the delivery of the item to the buyer within the time specified in the auction description.
      Not use unfair or fraudulent practices to artificially increase the price of items.
      Cooperate with the platform and buyers in case of disputes or refund requests.
    </p>
    
    <p>
      3. PROHIBITED ITEMS AND RESTRICTIONS
      The following types of products are not allowed to be sold on our platform:
      Counterfeit or fake items.
      Stolen or illegally obtained goods.
      Items prohibited by law (firearms, drugs, hazardous materials, etc.).
      Materials that infringe on third-party rights (trademarks, copyrights, patents, etc.).
      Products that promote hate, violence, or discrimination.
      Services or products that cannot be physically shipped (unless expressly authorized by the Platform).
      Violating these rules will result in the immediate removal of the listing and may lead to the suspension or closure of the Seller's account.
    </p>
    
    <p>
      4. FEES AND PAYMENTS
      The Platform retains a commission on each completed sale. The financial conditions include:
      A variable percentage of the final auction price, depending on the product category.
      Any additional fees for optional services such as advanced advertising or listing promotion.
      Payments to sellers will be made within 365 business days after the auction concludes and the buyer confirms receipt of the product.
      The Platform reserves the right to withhold funds in case of ongoing disputes or fraud reports.
    </p>
    
    <p>
      5. SHIPPING AND RETURN POLICIES
      The Seller is responsible for shipping the sold items within the stated timeframe.
      All items must be securely packaged to prevent damage during transport.
      The Seller must provide a valid tracking number for shipped items.
      The Seller agrees to comply with the Platform's return policy and to provide refunds in case of non-compliant or damaged items.
    </p>
    
    <p>
      6. SELLER CONDUCT
      The Seller commits to:
      Respect communication rules with buyers, avoiding offensive language or inappropriate behavior.
      Not manipulate auctions through fake bids or collusion with other users.
      Not attempt to complete sales outside the Platform to evade commission payments.
      Violating these rules may result in the immediate suspension of the account and exclusion from the Platform.
    </p>

    <p>
      7. DISPUTE RESOLUTION
      In case of issues with a buyer, the Platform offers a dispute resolution system that includes:
      Mediation between parties to reach an amicable solution.
      Customer service intervention to resolve the problem based on the Terms of Service.
      Possible refunds or disciplinary actions against sellers who fail to meet their sales obligations.
    </p>

    <p>
      8. CHANGES TO TERMS OF SERVICE
      We reserve the right to update or modify these Terms of Service at any time. Changes will take effect upon publication on the site. By continuing to use the Platform after  modifications, the user implicitly agrees to the new conditions.
    </p>
    
    <p>
      9. ACCOUNT CLOSURE
      The Seller may close their account at any time, provided there are no pending transactions or active disputes. The Platform reserves the right to close an account for:
      Violation of the Terms of Service.
      Fraudulent or suspicious activities.
      Repeated complaints from buyers.
    </p>
    
    <p>
      10. ACCEPTANCE OF TERMS
      By clicking "Accept" and proceeding with registration as a seller, the user declares that they have read, understood, and fully accepted these Terms of Service.
    </p>
  </div>
</div>

<!-- INPUT FORM TASK: SELLER-->
<div class="row row-cols-3 d-flex justify-content-center">
  <form action="?option=seller&task=seller" method="post" id="form" class="p-3 d-flex gap-4 flex-column bd-highlight ">
    <!-- SUBMIT: allow -->
    <div class="form-check d-flex justify-content-center">
      <input class="form-check-input m-1" type="checkbox" value="">
      <label class="form-check-label" for="formCheckDefault">Accept terms of service</label>
    </div>
    <button type="submit" class="btn btn-primary flex-grow-1 rounded-pill">Become a seller</button>
  </form>
</div>
