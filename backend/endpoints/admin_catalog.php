<?php
declare(strict_types=1);

/**
 * Admin CRUD endpoints for categories, diseases, symptoms, and reference sources.
 * Every operation enforces server-side admin authorization.
 */
function handleAdminCategories(PDO $pdo): void
{
    $admin = requireAuth('admin', $pdo);

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
        $rows = $pdo->query('SELECT * FROM medicine_categories ORDER BY name_en ASC')->fetchAll();
        jsonResponse(['categories' => $rows]);
    }
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        jsonResponse(['error' => 'Method not allowed'], 405);
    }

    $op = strtolower(sanitizeText($_POST['operation'] ?? 'save'));
    if ($op === 'delete') {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (!$id) jsonResponse(['error' => 'Invalid category ID'], 422);
        $del = $pdo->prepare('DELETE FROM medicine_categories WHERE id = :id');
        $del->execute(['id' => $id]);
        logActivity($pdo, (int)$admin['id'], 'category_deleted', 'medicine_categories', (string)$id);
        jsonResponse(['deleted' => $del->rowCount() > 0]);
    }

    $slug = strtolower(sanitizeText($_POST['slug'] ?? ''));
    $nameEn = sanitizeText($_POST['name_en'] ?? '');
    $nameBn = sanitizeText($_POST['name_bn'] ?? '');
    $descEn = sanitizeText($_POST['description_en'] ?? '');
    $descBn = sanitizeText($_POST['description_bn'] ?? '');

    if (!isValidSlug($slug) || !isWithinLength($nameEn, 1, 100) || !isWithinLength($nameBn, 1, 100)) {
        jsonResponse(['error' => 'Invalid category fields'], 422);
    }

    $stmt = $pdo->prepare(
        'INSERT INTO medicine_categories (slug, name_en, name_bn, description_en, description_bn)
         VALUES (:slug, :ne, :nb, :de, :db)
         ON DUPLICATE KEY UPDATE name_en = VALUES(name_en), name_bn = VALUES(name_bn),
         description_en = VALUES(description_en), description_bn = VALUES(description_bn)'
    );
    $stmt->execute([
        'slug' => $slug,
        'ne' => $nameEn,
        'nb' => $nameBn,
        'de' => $descEn !== '' ? $descEn : null,
        'db' => $descBn !== '' ? $descBn : null,
    ]);
    logActivity($pdo, (int)$admin['id'], 'category_saved', 'medicine_categories', $slug);
    jsonResponse(['saved' => true, 'slug' => $slug]);
}

function handleAdminDiseases(PDO $pdo): void
{
    $admin = requireAuth('admin', $pdo);

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
        $rows = $pdo->query('SELECT * FROM diseases ORDER BY name_en ASC')->fetchAll();
        jsonResponse(['diseases' => $rows]);
    }
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        jsonResponse(['error' => 'Method not allowed'], 405);
    }

    $op = strtolower(sanitizeText($_POST['operation'] ?? 'save'));
    if ($op === 'delete') {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (!$id) jsonResponse(['error' => 'Invalid disease ID'], 422);
        $del = $pdo->prepare('DELETE FROM diseases WHERE id = :id');
        $del->execute(['id' => $id]);
        logActivity($pdo, (int)$admin['id'], 'disease_deleted', 'diseases', (string)$id);
        jsonResponse(['deleted' => $del->rowCount() > 0]);
    }

    $slug = strtolower(sanitizeText($_POST['slug'] ?? ''));
    $catEn = sanitizeText($_POST['category_en'] ?? '');
    $catBn = sanitizeText($_POST['category_bn'] ?? '');
    $nameEn = sanitizeText($_POST['name_en'] ?? '');
    $nameBn = sanitizeText($_POST['name_bn'] ?? '');
    $descEn = sanitizeText($_POST['description_en'] ?? '');
    $warnEn = sanitizeText($_POST['warning_signs_en'] ?? '');
    $refSrc = sanitizeText($_POST['reference_source'] ?? '');
    $isDemo = isset($_POST['is_demo']) && $_POST['is_demo'] === '0' ? 0 : 1;

    if (!isValidSlug($slug) || !isWithinLength($nameEn, 1, 150) || !isWithinLength($nameBn, 1, 150)) {
        jsonResponse(['error' => 'Invalid disease fields'], 422);
    }

    $stmt = $pdo->prepare(
        'INSERT INTO diseases (slug, category_en, category_bn, name_en, name_bn, description_en, warning_signs_en, reference_source, is_demo)
         VALUES (:slug, :ce, :cb, :ne, :nb, :de, :we, :rs, :demo)
         ON DUPLICATE KEY UPDATE category_en = VALUES(category_en), category_bn = VALUES(category_bn),
         name_en = VALUES(name_en), name_bn = VALUES(name_bn), description_en = VALUES(description_en),
         warning_signs_en = VALUES(warning_signs_en), reference_source = VALUES(reference_source), is_demo = VALUES(is_demo)'
    );
    $stmt->execute([
        'slug' => $slug,
        'ce' => $catEn !== '' ? $catEn : null,
        'cb' => $catBn !== '' ? $catBn : null,
        'ne' => $nameEn,
        'nb' => $nameBn,
        'de' => $descEn !== '' ? $descEn : null,
        'we' => $warnEn !== '' ? $warnEn : null,
        'rs' => $refSrc !== '' ? $refSrc : null,
        'demo' => $isDemo,
    ]);
    logActivity($pdo, (int)$admin['id'], 'disease_saved', 'diseases', $slug);
    jsonResponse(['saved' => true, 'slug' => $slug]);
}

function handleAdminSymptoms(PDO $pdo): void
{
    $admin = requireAuth('admin', $pdo);

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
        $rows = $pdo->query('SELECT * FROM symptoms ORDER BY name_en ASC')->fetchAll();
        jsonResponse(['symptoms' => $rows]);
    }
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        jsonResponse(['error' => 'Method not allowed'], 405);
    }

    $op = strtolower(sanitizeText($_POST['operation'] ?? 'save'));
    if ($op === 'delete') {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (!$id) jsonResponse(['error' => 'Invalid symptom ID'], 422);
        $del = $pdo->prepare('DELETE FROM symptoms WHERE id = :id');
        $del->execute(['id' => $id]);
        logActivity($pdo, (int)$admin['id'], 'symptom_deleted', 'symptoms', (string)$id);
        jsonResponse(['deleted' => $del->rowCount() > 0]);
    }

    $slug = strtolower(sanitizeText($_POST['slug'] ?? ''));
    $nameEn = sanitizeText($_POST['name_en'] ?? '');
    $nameBn = sanitizeText($_POST['name_bn'] ?? '');
    $descEn = sanitizeText($_POST['description_en'] ?? '');

    if (!isValidSlug($slug) || !isWithinLength($nameEn, 1, 150) || !isWithinLength($nameBn, 1, 150)) {
        jsonResponse(['error' => 'Invalid symptom fields'], 422);
    }

    $stmt = $pdo->prepare(
        'INSERT INTO symptoms (slug, name_en, name_bn, description_en)
         VALUES (:slug, :ne, :nb, :de)
         ON DUPLICATE KEY UPDATE name_en = VALUES(name_en), name_bn = VALUES(name_bn), description_en = VALUES(description_en)'
    );
    $stmt->execute([
        'slug' => $slug,
        'ne' => $nameEn,
        'nb' => $nameBn,
        'de' => $descEn !== '' ? $descEn : null,
    ]);
    logActivity($pdo, (int)$admin['id'], 'symptom_saved', 'symptoms', $slug);
    jsonResponse(['saved' => true, 'slug' => $slug]);
}

function handleAdminSources(PDO $pdo): void
{
    $admin = requireAuth('admin', $pdo);

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
        $rows = $pdo->query(
            'SELECT ms.*, m.name_en AS medicine_name, m.slug AS medicine_slug
             FROM medicine_sources ms
             INNER JOIN medicines m ON m.id = ms.medicine_id
             ORDER BY ms.created_at DESC'
        )->fetchAll();
        jsonResponse(['sources' => $rows]);
    }
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        jsonResponse(['error' => 'Method not allowed'], 405);
    }

    $op = strtolower(sanitizeText($_POST['operation'] ?? 'save'));
    if ($op === 'delete') {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (!$id) jsonResponse(['error' => 'Invalid source ID'], 422);
        $del = $pdo->prepare('DELETE FROM medicine_sources WHERE id = :id');
        $del->execute(['id' => $id]);
        logActivity($pdo, (int)$admin['id'], 'source_deleted', 'medicine_sources', (string)$id);
        jsonResponse(['deleted' => $del->rowCount() > 0]);
    }

    $medicineId = filter_input(INPUT_POST, 'medicine_id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $title = sanitizeText($_POST['source_title'] ?? '');
    $author = sanitizeText($_POST['author_or_org'] ?? '');
    $pub = sanitizeText($_POST['publication_details'] ?? '');
    $page = sanitizeText($_POST['page_number'] ?? '');
    $url = sanitizeText($_POST['source_url'] ?? '');
    $status = strtolower(sanitizeText($_POST['verification_status'] ?? 'demo'));

    if (!$medicineId || !isWithinLength($title, 1, 255) || !in_array($status, ['demo', 'verified'], true)) {
        jsonResponse(['error' => 'Invalid source fields'], 422);
    }

    if ($url !== '' && !filter_var($url, FILTER_VALIDATE_URL)) {
        jsonResponse(['error' => 'Invalid source URL'], 422);
    }

    $stmt = $pdo->prepare(
        'INSERT INTO medicine_sources (medicine_id, source_title, author_or_org, publication_details, page_number, source_url, verification_status)
         VALUES (:mid, :title, :author, :pub, :page, :url, :status)'
    );
    $stmt->execute([
        'mid' => $medicineId,
        'title' => $title,
        'author' => $author !== '' ? $author : null,
        'pub' => $pub !== '' ? $pub : null,
        'page' => $page !== '' ? $page : null,
        'url' => $url !== '' ? $url : null,
        'status' => $status,
    ]);
    logActivity($pdo, (int)$admin['id'], 'source_added', 'medicine_sources', (string)$pdo->lastInsertId());
    jsonResponse(['saved' => true]);
}
