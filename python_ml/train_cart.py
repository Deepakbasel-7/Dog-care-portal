import csv
import json
import os
import random
import matplotlib.pyplot as plt
import seaborn as sns
import numpy as np

# Encoding maps for categorical features
GENDER_MAP = {"Male": 0, "Female": 1}
EATING_MAP = {"Normal": 0, "Overeating": 1, "Under-eating": 2}  
ACTIVITY_MAP = {"Low": 0, "Moderate": 1, "Active": 2}

# ------------------------ Data Loading ------------------------
def load_data(filename):
    with open(filename, 'r') as file:
        reader = csv.reader(file)
        headers = next(reader)  
        dataset = []
        for row in reader:
            encoded_row = [
                int(row[0]),                        # age
                float(row[1]),                      # weight
                GENDER_MAP.get(row[2], 0),          # gender
                EATING_MAP.get(row[3], 0),          # eating_habit
                ACTIVITY_MAP.get(row[4], 1),        # activity_level
                int(row[5]),                        # last_vet_visit_days
                row[6]                              # health_status label
            ]
            dataset.append(encoded_row)
    return headers, dataset

# ------------------------ Decision Tree Functions ------------------------
def gini_index(groups, class_values):
    total_instances = sum([len(group) for group in groups])
    gini = 0.0
    for group in groups:
        size = len(group)
        if size == 0:
            continue
        score = 0.0
        for class_val in class_values:
            proportion = [row[-1] for row in group].count(class_val) / size
            score += proportion * proportion
        gini += (1 - score) * (size / total_instances)
    return gini

def test_split(index, value, dataset):
    left, right = [], []
    for row in dataset:
        if float(row[index]) < float(value):
            left.append(row)
        else:
            right.append(row)
    return left, right

def get_split(dataset):
    class_values = list(set(row[-1] for row in dataset))
    best_index, best_value, best_score, best_groups = 999, None, 999, None
    for index in range(len(dataset[0]) - 1):
        for row in dataset:
            groups = test_split(index, row[index], dataset)
            gini = gini_index(groups, class_values)
            if gini < best_score:
                best_index, best_value, best_score, best_groups = index, row[index], gini, groups
    return {'index': best_index, 'value': best_value, 'groups': best_groups}

def to_terminal(group):
    outcomes = [row[-1] for row in group]
    return max(set(outcomes), key=outcomes.count)

def split(node, max_depth, min_size, depth):
    left, right = node['groups']
    del(node['groups'])

    if not left or not right:
        node['left'] = node['right'] = to_terminal(left + right)
        return

    if depth >= max_depth:
        node['left'], node['right'] = to_terminal(left), to_terminal(right)
        return

    if len(left) <= min_size:
        node['left'] = to_terminal(left)
    else:
        node['left'] = get_split(left)
        split(node['left'], max_depth, min_size, depth + 1)

    if len(right) <= min_size:
        node['right'] = to_terminal(right)
    else:
        node['right'] = get_split(right)
        split(node['right'], max_depth, min_size, depth + 1)

def build_tree(train, max_depth, min_size):
    root = get_split(train)
    split(root, max_depth, min_size, 1)
    return root

def predict(node, row):
    if isinstance(node, dict):
        if float(row[node['index']]) < float(node['value']):
            return predict(node['left'], row)
        else:
            return predict(node['right'], row)
    else:
        return node

def plot_confusion_matrix(tp, fp, fn, tn):
    cm = np.array([[tp, fp],
                   [fn, tn]])
    labels = ['Healthy', 'Needs Vet Checkup']
    
    plt.figure(figsize=(6,5))
    sns.heatmap(cm, annot=True, fmt='d', cmap='Blues',
                xticklabels=labels, yticklabels=labels)
    plt.ylabel('Actual')
    plt.xlabel('Predicted')
    plt.title('Confusion Matrix')
    plt.show()

# ------------------------ Training and Evaluation ------------------------
def train_and_get_metrics(data, part_name="Part"):
    tree = build_tree(data, max_depth=5, min_size=5)
    
    y_true = [row[-1] for row in data]
    y_pred = [predict(tree, row) for row in data]
    
    TP = sum(1 for yt, yp in zip(y_true, y_pred) if yt == "Healthy" and yp == "Healthy")
    TN = sum(1 for yt, yp in zip(y_true, y_pred) if yt == "Needs Vet Checkup" and yp == "Needs Vet Checkup")
    FP = sum(1 for yt, yp in zip(y_true, y_pred) if yt == "Needs Vet Checkup" and yp == "Healthy")
    FN = sum(1 for yt, yp in zip(y_true, y_pred) if yt == "Healthy" and yp == "Needs Vet Checkup")

    accuracy = (TP + TN) / len(data) * 100
    precision = TP / (TP + FP) * 100 if (TP + FP) > 0 else 0
    recall = TP / (TP + FN) * 100 if (TP + FN) > 0 else 0
    f1_score = (2 * precision * recall) / (precision + recall) if (precision + recall) > 0 else 0

    print(f"\n MODEL EVALUATION RESULTS ON {part_name}:")
    print(f" Accuracy: {accuracy:.2f}%")
    print(f" Precision: {precision:.2f}%")
    print(f" Recall: {recall:.2f}%")
    print(f" F1 Score: {f1_score:.2f}%")
    print(f"TP: {TP}, FP: {FP}, FN: {FN}, TN: {TN}")

    # Plot confusion matrix
    plot_confusion_matrix(TP, FP, FN, TN)

    return {'Accuracy': accuracy, 'Precision': precision, 'Recall': recall, 'F1 Score': f1_score}

def plot_metrics_comparison(metrics1, metrics2, labels=['30% of Data', '70% of Data']):
    metrics_names = ['Accuracy', 'Precision', 'Recall', 'F1 Score']
    values1 = [metrics1[m] for m in metrics_names]
    values2 = [metrics2[m] for m in metrics_names]

    x = np.arange(len(metrics_names))
    width = 0.35

    plt.figure(figsize=(8,5))
    plt.bar(x - width/2, values1, width, label=labels[0], color='skyblue')
    plt.bar(x + width/2, values2, width, label=labels[1], color='salmon')
    plt.ylim(0, 100)
    plt.xticks(x, metrics_names)
    plt.ylabel('Percentage (%)')
    plt.title('Comparison of Model Evaluation Metrics')
    plt.legend()
    for i in range(len(metrics_names)):
        plt.text(i - width/2, values1[i] + 2, f"{values1[i]:.1f}%", ha='center')
        plt.text(i + width/2, values2[i] + 2, f"{values2[i]:.1f}%", ha='center')
    plt.show()

# ------------------------ Main ------------------------
if __name__ == '__main__':
    headers, dataset = load_data('training_data.csv')

    # Shuffle and split dataset
    random.shuffle(dataset)
    split_point = int(len(dataset) * 0.3)
    part1 = dataset[:split_point]   
    part2 = dataset[split_point:]   

    # Train and get metrics for both parts
    metrics_30 = train_and_get_metrics(part1, "30% of Data")
    metrics_70 = train_and_get_metrics(part2, "70% of Data")

    # Plot comparison in percentages
    plot_metrics_comparison(metrics_30, metrics_70)
