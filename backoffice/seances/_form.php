
<div class="w-full max-w-xl bg-slate-900 border border-slate-700 rounded-2xl p-6 shadow-xl">
<h1 class="text-2xl font-bold text-center mb-5 text-white">Gestion des séances</h1>
<?php foreach ($errors as $error): ?>
<p class="bg-red-500/10 text-red-400 border border-red-500/30 rounded-lg p-2 mb-2 text-sm"><?= htmlspecialchars($error) ?></p>
<?php endforeach; ?>
<form method="POST" class="space-y-3">
<div>
<label for="titre" class="block text-sm font-medium mb-1">Titre</label>
<input type="text" id="titre" name="titre" required maxlength="150" value="<?= htmlspecialchars($old['titre']) ?>" class="w-full bg-slate-800 border border-slate-700 rounded-lg px-3 py-2 text-sm outline-none focus:border-cyan-500">
</div>
<div>
<label for="description" class="block text-sm font-medium mb-1">Description</label>
<textarea id="description" name="description" rows="2" class="w-full bg-slate-800 border border-slate-700 rounded-lg px-3 py-2 text-sm outline-none focus:border-cyan-500"><?= htmlspecialchars($old['description']) ?></textarea>
</div>
<div>
<label for="date_seance" class="block text-sm font-medium mb-1">Date et heure</label>
<input type="datetime-local" id="date_seance" name="date_seance" required value="<?= htmlspecialchars($old['date_seance']) ?>" class="w-full bg-slate-800 border border-slate-700 rounded-lg px-3 py-2 text-sm outline-none focus:border-cyan-500">
</div>
<div class="grid grid-cols-2 gap-3">
<div>
<label for="capacite" class="block text-sm font-medium mb-1">Capacité</label>
<input type="number" id="capacite" name="capacite" min="1" required value="<?= htmlspecialchars($old['capacite']) ?>" class="w-full bg-slate-800 border border-slate-700 rounded-lg px-3 py-2 text-sm outline-none focus:border-cyan-500">
</div>
<div>
<label for="prix" class="block text-sm font-medium mb-1">Prix (DH)</label>
<input type="number" id="prix" name="prix" min="0" step="0.01" required value="<?= htmlspecialchars($old['prix']) ?>" class="w-full bg-slate-800 border border-slate-700 rounded-lg px-3 py-2 text-sm outline-none focus:border-cyan-500">
</div>
</div>
<div class="grid grid-cols-2 gap-3">
<div>
<label for="niveau" class="block text-sm font-medium mb-1">Niveau</label>
<select id="niveau" name="niveau" class="w-full bg-slate-800 border border-slate-700 rounded-lg px-3 py-2 text-sm outline-none focus:border-cyan-500">
<?php foreach (['debutant', 'intermediaire', 'avance'] as $n): ?>
<option value="<?= $n ?>" <?= $old['niveau'] === $n ? 'selected' : '' ?>><?= $n ?></option>
<?php endforeach; ?>
</select>
</div>
<div>
<label for="age_minimum" class="block text-sm font-medium mb-1">Âge minimum</label>
<input type="number" id="age_minimum" name="age_minimum" min="0" value="<?= htmlspecialchars($old['age_minimum']) ?>" class="w-full bg-slate-800 border border-slate-700 rounded-lg px-3 py-2 text-sm outline-none focus:border-cyan-500">
</div>
</div>
<div class="flex gap-3 pt-2">
<button type="submit" class="flex-1 bg-cyan-600 hover:bg-cyan-500 text-white font-semibold rounded-lg py-2 text-sm transition"><?= htmlspecialchars($libelleBouton) ?></button>
<a href="index.php" class="flex-1 text-center bg-slate-700 hover:bg-slate-600 text-white rounded-lg py-2 text-sm transition">Annuler</a>
</div>
</form>
</div>
