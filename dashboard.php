<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
require_login();

$user = get_user();
$avatar = strtoupper(substr($user['username'], 0, 1));

// Member since
$stmt = $conn->prepare("SELECT created_at FROM users WHERE id = ?");
$stmt->bind_param("i", $user['id']);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();
$member_since = date("M j, Y", strtotime($row['created_at']));

// Total sessions played
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM scores WHERE user_id = ?");
$stmt->bind_param("i", $user['id']);
$stmt->execute();
$total_sessions = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

// Best scores per game
$stmt = $conn->prepare("SELECT game, MAX(score) as best FROM scores WHERE user_id = ? GROUP BY game ORDER BY best DESC");
$stmt->bind_param("i", $user['id']);
$stmt->execute();
$scores_result = $stmt->get_result();
$best_scores = [];
while ($r = $scores_result->fetch_assoc()) {
    $best_scores[$r['game']] = $r['best'];
}
$stmt->close();

// All games list
$games = [
    ['file'=>'tictactoe', 'name'=>'Tic-Tac-Toe',  'icon'=>'❌', 'desc'=>'2 players or vs AI',   'tag'=>'MULTIPLAYER'],
    ['file'=>'snake',     'name'=>'Snake',          'icon'=>'🐍', 'desc'=>'Eat and grow',          'tag'=>'CLASSIC'],
    ['file'=>'memory',    'name'=>'Memory Match',   'icon'=>'🧠', 'desc'=>'Match all pairs',       'tag'=>'PUZZLE'],
    ['file'=>'2048',      'name'=>'2048',           'icon'=>'🔢', 'desc'=>'Merge to 2048',         'tag'=>'PUZZLE'],
    ['file'=>'minesweeper','name'=>'Minesweeper',   'icon'=>'💣', 'desc'=>'Avoid all mines',      'tag'=>'STRATEGY'],
    ['file'=>'breakout',  'name'=>'Breakout',       'icon'=>'🏓', 'desc'=>'Smash the bricks',      'tag'=>'ARCADE'],
    ['file'=>'flappy',    'name'=>'Flappy Bird',    'icon'=>'🐦', 'desc'=>'Dodge the pipes',       'tag'=>'ARCADE'],
    ['file'=>'wordle',    'name'=>'Wordle',         'icon'=>'📝', 'desc'=>'Guess the word',        'tag'=>'WORD'],
    ['file'=>'sudoku',    'name'=>'Sudoku',         'icon'=>'🔷', 'desc'=>'Fill the 9×9 grid',    'tag'=>'LOGIC'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Dashboard — ScrewX</title>
  <link rel="stylesheet" href="css/style.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap" rel="stylesheet">
</head>
<body>

<nav class="navbar">
  <a href="index.php" class="logo">
    <span class="logo-box">SX</span>
    <span class="logo-text">ScrewX</span>
  </a>
  <ul class="nav-links">
    <li><a href="index.php#games">Games</a></li>
    <li><span class="nav-user">Hi, <?= htmlspecialchars($user['username']) ?></span></li>
    <li><a href="logout.php" class="btn-white">Log Out</a></li>
  </ul>
</nav>

<div class="dashboard-page">

  <div class="dash-header">
    <h1>Dashboard</h1>
    <p>Welcome back, <?= htmlspecialchars($user['username']) ?>. Ready to play?</p>
  </div>

  <div class="dash-body">

    <!-- Stats -->
    <div class="dash-stats">
      <div class="d-stat">
        <div class="num"><?= count($games) ?></div>
        <div class="lbl">Games Available</div>
      </div>
      <div class="d-stat">
        <div class="num"><?= $total_sessions ?></div>
        <div class="lbl">Sessions Played</div>
      </div>
      <div class="d-stat">
        <div class="num"><?= count($best_scores) ?></div>
        <div class="lbl">Games with Scores</div>
      </div>
      <div class="d-stat">
        <div class="num" style="font-size:18px;padding-top:6px"><?= $member_since ?></div>
        <div class="lbl">Member Since</div>
      </div>
    </div>

    <!-- All Games -->
    <div class="dash-section-title">All Games</div>
    <div class="dash-games">
      <?php foreach ($games as $g): ?>
        <a href="games/<?= $g['file'] ?>.html" class="d-game-card">
          <div class="d-game-icon"><?= $g['icon'] ?></div>
          <div class="d-game-info">
            <div class="d-game-name"><?= $g['name'] ?></div>
            <div class="d-game-desc"><?= $g['desc'] ?></div>
          </div>
          <span class="d-game-arrow">→</span>
        </a>
      <?php endforeach; ?>
    </div>

    <!-- Best Scores -->
    <?php if (!empty($best_scores)): ?>
    <div class="dash-section-title">Your Best Scores</div>
    <div class="dash-games">
      <?php foreach ($best_scores as $game => $score): 
        // Find icon for this game
        $icon = '🎮';
        foreach ($games as $g) { if ($g['file'] === $game) { $icon = $g['icon']; break; } }
      ?>
        <div class="d-game-card" style="cursor:default">
          <div class="d-game-icon"><?= $icon ?></div>
          <div class="d-game-info">
            <div class="d-game-name"><?= htmlspecialchars(ucfirst($game)) ?></div>
            <div class="d-game-desc">Best score</div>
          </div>
          <span style="font-size:20px;font-weight:800;color:var(--text)"><?= number_format($score) ?></span>
        </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Profile -->
    <div class="dash-section-title">Your Profile</div>
    <div class="profile-card">
      <div class="profile-left">
        <div class="profile-avatar"><?= $avatar ?></div>
        <div>
          <div class="profile-name"><?= htmlspecialchars($user['username']) ?></div>
          <div class="profile-email"><?= htmlspecialchars($user['email']) ?></div>
        </div>
      </div>
      <a href="logout.php" class="btn-logout">Log Out</a>
    </div>

  </div>
</div>

</body>
</html>


---------------------------------------------------------
-- 1. CREATING THE TABLES
---------------------------------------------------------

CREATE TABLE Customers (
    CustomerID INT PRIMARY KEY,
    CustomerName VARCHAR(255),
    City VARCHAR(100),
    Email VARCHAR(255)
); 

CREATE TABLE Products (
    ProductID INT PRIMARY KEY,
    ProductName VARCHAR(255),
    Category VARCHAR(100),
    Price DECIMAL(10, 2)
); 

CREATE TABLE Suppliers (
    SupplierID INT PRIMARY KEY,
    SupplierName VARCHAR(255),
    City VARCHAR(100)
);

CREATE TABLE Orders (
    OrderID INT PRIMARY KEY,
    CustomerID INT,
    OrderDate DATE,
    TotalAmount DECIMAL(10, 2),
    FOREIGN KEY (CustomerID) REFERENCES Customers(CustomerID)
); 

CREATE TABLE OrderDetails (
    OrderDetailID INT PRIMARY KEY,
    OrderID INT,
    ProductID INT,
    Quantity INT,
    Price DECIMAL(10, 2),
    FOREIGN KEY (OrderID) REFERENCES Orders(OrderID),
    FOREIGN KEY (ProductID) REFERENCES Products(ProductID)
);

CREATE TABLE ProductSupplier (
    ProductID INT,
    SupplierID INT,
    PRIMARY KEY (ProductID, SupplierID),
    FOREIGN KEY (ProductID) REFERENCES Products(ProductID),
    FOREIGN KEY (SupplierID) REFERENCES Suppliers(SupplierID)
); 

---------------------------------------------------------
-- 2. INSERTING SAMPLE DATA
---------------------------------------------------------

INSERT INTO Customers VALUES (1, 'Krish', 'Vadodara', 'krish@mail.com');
INSERT INTO Customers VALUES (2, 'Vatsa', 'Surat', 'vatsa@mail.com');
INSERT INTO Customers VALUES (3, 'Amit', 'Ahmedabad', 'amit@mail.com');

INSERT INTO Products VALUES (101, 'Laptop', 'Electronics', 50000);
INSERT INTO Products VALUES (102, 'Mouse', 'Electronics', 500);
INSERT INTO Products VALUES (103, 'Chair', 'Furniture', 2000);

INSERT INTO Suppliers VALUES (501, 'Tech Supplies', 'Mumbai');
INSERT INTO Suppliers VALUES (502, 'Office Co', 'Delhi');

INSERT INTO ProductSupplier VALUES (101, 501);
INSERT INTO ProductSupplier VALUES (101, 502);
INSERT INTO ProductSupplier VALUES (103, 502);

INSERT INTO Orders VALUES (1001, 1, '2026-03-31', 50500);
INSERT INTO Orders VALUES (1002, 1, '2026-04-01', 2000);
INSERT INTO Orders VALUES (1003, 2, '2026-03-20', 500);

INSERT INTO OrderDetails VALUES (1, 1001, 101, 1, 50000);
INSERT INTO OrderDetails VALUES (2, 1001, 102, 1, 500);
INSERT INTO OrderDetails VALUES (3, 1003, 102, 1, 500);

---------------------------------------------------------
-- 3. THE 20 EXAM QUERIES (Beginner Style)
---------------------------------------------------------

-- 1. Customers who spent more than the overall average [cite: 33]
SELECT CustomerID, SUM(TotalAmount) 
FROM Orders 
GROUP BY CustomerID 
HAVING SUM(TotalAmount) > (SELECT AVG(TotalAmount) FROM Orders);

-- 2. Products sold more than the average quantity [cite: 34]
SELECT ProductID, SUM(Quantity) 
FROM OrderDetails 
GROUP BY ProductID 
HAVING SUM(Quantity) > (SELECT AVG(Quantity) FROM OrderDetails);

-- 3. Customers who bought every product in 'Electronics' [cite: 35]
SELECT CustomerName FROM Customers C
WHERE NOT EXISTS (
    SELECT ProductID FROM Products WHERE Category = 'Electronics'
    EXCEPT
    SELECT ProductID FROM OrderDetails OD 
    JOIN Orders O ON OD.OrderID = O.OrderID 
    WHERE O.CustomerID = C.CustomerID
);

-- 4. Orders where price is higher than the sum of category averages [cite: 36]
SELECT OrderID FROM Orders 
WHERE TotalAmount > (SELECT SUM(AvgPrice) FROM (SELECT AVG(Price) AS AvgPrice FROM Products GROUP BY Category) AS Temp);

-- 5. Products with more suppliers than the average product has [cite: 37]
SELECT ProductID FROM ProductSupplier 
GROUP BY ProductID 
HAVING COUNT(SupplierID) > (SELECT COUNT(SupplierID)*1.0 / COUNT(DISTINCT ProductID) FROM ProductSupplier);

-- 6. Customers who never bought anything from 'Furniture' [cite: 38]
SELECT CustomerName FROM Customers 
WHERE CustomerID NOT IN (
    SELECT CustomerID FROM Orders O 
    JOIN OrderDetails OD ON O.OrderID = OD.OrderID 
    JOIN Products P ON OD.ProductID = P.ProductID 
    WHERE P.Category = 'Furniture'
);

-- 7. Suppliers serving customers in more than one city [cite: 39]
SELECT S.SupplierName 
FROM Suppliers S
JOIN ProductSupplier PS ON S.SupplierID = PS.SupplierID
JOIN OrderDetails OD ON PS.ProductID = OD.ProductID
JOIN Orders O ON OD.OrderID = O.OrderID
JOIN Customers C ON O.CustomerID = C.CustomerID
GROUP BY S.SupplierName 
HAVING COUNT(DISTINCT C.City) > 1;

-- 8. Customer avg spending vs another customer's max [cite: 40]
SELECT CustomerID FROM Orders 
GROUP BY CustomerID 
HAVING AVG(TotalAmount) > (SELECT MAX(TotalAmount) FROM Orders WHERE CustomerID = 2);

-- 9. Products priced high in their own group but low compared to another [cite: 41]
SELECT * FROM Products P1
WHERE Price > (SELECT AVG(Price) FROM Products P2 WHERE P2.Category = P1.Category)
AND Price < (SELECT MAX(Price) FROM Products WHERE Category = 'Electronics');

-- 10. Customers who ordered two days in a row [cite: 42]
SELECT DISTINCT A.CustomerID 
FROM Orders A, Orders B 
WHERE A.CustomerID = B.CustomerID 
AND B.OrderDate = DATEADD(day, 1, A.OrderDate);

-- 11. Top 3 products using a CTE [cite: 43]
WITH ProductSales AS (
    SELECT ProductID, SUM(Quantity) AS TotalQty 
    FROM OrderDetails GROUP BY ProductID
)
SELECT TOP 3 * FROM ProductSales ORDER BY TotalQty DESC;

-- 12. Big spenders compared to their own city average [cite: 44]
WITH CitySpending AS (
    SELECT C.CustomerID, C.City, SUM(O.TotalAmount) AS Total 
    FROM Customers C JOIN Orders O ON C.CustomerID = O.CustomerID GROUP BY C.CustomerID, C.City
)
SELECT * FROM CitySpending S1 
WHERE Total > (SELECT AVG(Total) FROM CitySpending S2 WHERE S2.City = S1.City);

-- 13. Orders with 1 category but multiple suppliers [cite: 45]
SELECT OrderID FROM OrderDetails OD
JOIN Products P ON OD.ProductID = P.ProductID
JOIN ProductSupplier PS ON P.ProductID = PS.ProductID
GROUP BY OrderID
HAVING COUNT(DISTINCT Category) = 1 AND COUNT(DISTINCT SupplierID) > 1;

-- 14. Customers with more orders than the average customer [cite: 46]
SELECT CustomerID FROM Orders 
GROUP BY CustomerID 
HAVING COUNT(OrderID) > (SELECT COUNT(OrderID)*1.0 / COUNT(DISTINCT CustomerID) FROM Orders);

-- 15. Products that have a supplier but zero orders [cite: 47]
SELECT ProductID FROM ProductSupplier 
WHERE ProductID NOT IN (SELECT ProductID FROM OrderDetails);

-- 16. Suppliers where every one of their products has been sold [cite: 48]
SELECT SupplierID FROM ProductSupplier PS
WHERE NOT EXISTS (
    SELECT ProductID FROM ProductSupplier WHERE SupplierID = PS.SupplierID
    EXCEPT
    SELECT ProductID FROM OrderDetails
);

-- 17. The biggest spender in each city [cite: 49]
SELECT CustomerID, City FROM (
    SELECT CustomerID, City, SUM(TotalAmount) AS Spent,
    RANK() OVER(PARTITION BY City ORDER BY SUM(TotalAmount) DESC) AS Pos
    FROM Customers C JOIN Orders O ON C.CustomerID = O.CustomerID GROUP BY CustomerID, City
) AS Result WHERE Pos = 1;

-- 18. Calculating running total per customer [cite: 50]
WITH SalesLog AS (
    SELECT CustomerID, OrderDate, TotalAmount,
    SUM(TotalAmount) OVER(PARTITION BY CustomerID ORDER BY OrderDate) AS RunningTotal
    FROM Orders
)
SELECT * FROM SalesLog;

-- 19. Low revenue but high volume products [cite: 51]
SELECT ProductID FROM OrderDetails 
GROUP BY ProductID 
HAVING SUM(Quantity * Price) < (SELECT AVG(Price*Quantity) FROM OrderDetails)
AND SUM(Quantity) > (SELECT AVG(Quantity) FROM OrderDetails);

-- 20. Simple trigger for a limit [cite: 52]
CREATE TRIGGER CheckLimit ON Orders AFTER INSERT AS
BEGIN
    IF (SELECT TotalAmount FROM inserted) > 10000
    BEGIN
        PRINT 'Too expensive!';
        ROLLBACK;
    END
END;